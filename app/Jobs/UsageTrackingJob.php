<?php

namespace App\Jobs;

use App\Models\Session;
use App\Services\RouterService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UsageTrackingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 3;

    /**
     * Execute the job to track session usage.
     */
    public function handle(RouterService $routerService): void
    {
        Log::info('UsageTrackingJob: Starting usage tracking');

        // Get all active sessions
        $activeSessions = Session::with(['user', 'plan', 'router'])
            ->where('status', 'active')
            ->whereHas('router', function ($query) {
                $query->where('is_active', true);
            })
            ->get();

        $updatedCount = 0;
        $errorCount = 0;

        foreach ($activeSessions as $session) {
            try {
                // Get current usage from router
                $usage = $routerService->getUserUsage($session->router, $session->mac_address);
                
                if ($usage) {
                    // Calculate duration in minutes
                    $durationMinutes = Carbon::parse($session->started_at)->diffInMinutes(Carbon::now());
                    
                    // Update session with current usage
                    $session->update([
                        'duration_minutes' => $durationMinutes,
                        'data_used_mb' => $usage['data_used_mb'],
                        'updated_at' => Carbon::now(),
                    ]);

                    // Check if session should be expired due to usage
                    if ($this->shouldExpireSession($session)) {
                        SessionExpiryJob::dispatch()->onQueue('high');
                    }

                    $updatedCount++;

                    // Log high usage warning
                    if ($this->isHighUsage($session)) {
                        Log::warning("UsageTrackingJob: High usage detected for session {$session->id}", [
                            'user_email' => $session->user->email,
                            'data_used_mb' => $usage['data_used_mb'],
                            'data_limit_mb' => $session->plan->data_limit_mb,
                            'duration_minutes' => $durationMinutes,
                        ]);
                    }
                }

            } catch (\Exception $e) {
                $errorCount++;
                Log::error("UsageTrackingJob: Failed to track usage for session {$session->id}", [
                    'error' => $e->getMessage(),
                    'user_email' => $session->user->email ?? 'unknown',
                ]);
            }
        }

        Log::info('UsageTrackingJob: Completed usage tracking', [
            'updated_sessions' => $updatedCount,
            'errors' => $errorCount,
            'total_sessions' => $activeSessions->count(),
        ]);
    }

    /**
     * Check if session should be expired based on current usage.
     */
    private function shouldExpireSession(Session $session): bool
    {
        // Check data limit
        if ($session->plan->data_limit_mb && $session->data_used_mb >= $session->plan->data_limit_mb) {
            return true;
        }

        // Check time limit
        if ($session->expires_at && $session->expires_at <= Carbon::now()) {
            return true;
        }

        return false;
    }

    /**
     * Check if session has high usage (warning threshold).
     */
    private function isHighUsage(Session $session): bool
    {
        // Data usage warning at 80%
        if ($session->plan->data_limit_mb) {
            $usagePercentage = ($session->data_used_mb / $session->plan->data_limit_mb) * 100;
            if ($usagePercentage >= 80) {
                return true;
            }
        }

        // Time usage warning at 80%
        if ($session->expires_at) {
            $totalMinutes = Carbon::parse($session->started_at)->diffInMinutes($session->expires_at);
            $usagePercentage = ($session->duration_minutes / $totalMinutes) * 100;
            if ($usagePercentage >= 80) {
                return true;
            }
        }

        return false;
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('UsageTrackingJob: Job failed completely', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
