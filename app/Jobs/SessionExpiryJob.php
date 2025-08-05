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

class SessionExpiryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300; // 5 minutes
    public int $tries = 3;

    /**
     * Execute the job to check and expire sessions.
     */
    public function handle(RouterService $routerService): void
    {
        Log::info('SessionExpiryJob: Starting session expiry check');

        // Get all active sessions that should be expired
        $expiredSessions = Session::with(['user', 'plan', 'router'])
            ->where('status', 'active')
            ->where(function ($query) {
                // Time-based expiry
                $query->whereNotNull('expires_at')
                    ->where('expires_at', '<=', Carbon::now())
                    // Data-based expiry
                    ->orWhere(function ($subQuery) {
                        $subQuery->whereHas('plan', function ($planQuery) {
                            $planQuery->whereNotNull('data_limit_mb');
                        })->whereRaw('data_used_mb >= (SELECT data_limit_mb FROM plans WHERE plans.id = sessions.plan_id)');
                    });
            })
            ->get();

        $expiredCount = 0;
        $errorCount = 0;

        foreach ($expiredSessions as $session) {
            try {
                // Determine expiry reason
                $reason = $this->determineExpiryReason($session);
                
                // Disconnect from router
                if ($session->router && $session->router->is_active) {
                    $routerService->disconnectUser($session->router, $session->mac_address);
                }

                // Update session status
                $session->update([
                    'status' => 'expired',
                    'ended_at' => Carbon::now(),
                    'termination_reason' => $reason,
                ]);

                // Log activity
                activity()
                    ->performedOn($session)
                    ->withProperties([
                        'reason' => $reason,
                        'user_id' => $session->user_id,
                        'duration_minutes' => $session->duration_minutes,
                        'data_used_mb' => $session->data_used_mb,
                    ])
                    ->log('session_expired');

                $expiredCount++;

                Log::info("SessionExpiryJob: Expired session {$session->id} for user {$session->user->email}", [
                    'reason' => $reason,
                    'duration' => $session->duration_minutes,
                    'data_used' => $session->data_used_mb,
                ]);

            } catch (\Exception $e) {
                $errorCount++;
                Log::error("SessionExpiryJob: Failed to expire session {$session->id}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        Log::info('SessionExpiryJob: Completed session expiry check', [
            'expired_sessions' => $expiredCount,
            'errors' => $errorCount,
            'total_checked' => $expiredSessions->count(),
        ]);
    }

    /**
     * Determine the reason for session expiry.
     */
    private function determineExpiryReason(Session $session): string
    {
        if ($session->expires_at && $session->expires_at <= Carbon::now()) {
            return 'time_limit_reached';
        }

        if ($session->plan->data_limit_mb && $session->data_used_mb >= $session->plan->data_limit_mb) {
            return 'data_limit_reached';
        }

        return 'system_expiry';
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SessionExpiryJob: Job failed completely', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
