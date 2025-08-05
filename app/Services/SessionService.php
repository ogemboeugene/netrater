<?php

namespace App\Services;

use App\Models\Session;
use App\Models\User;
use App\Models\Plan;
use App\Models\Router;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Session Service for NetRator WiFi Billing System
 * 
 * Manages user sessions with real-time tracking,
 * usage monitoring, and automatic enforcement.
 */
class SessionService
{
    private RouterService $routerService;

    public function __construct(RouterService $routerService)
    {
        $this->routerService = $routerService;
    }

    /**
     * Create new session
     */
    public function createSession(User $user, Plan $plan, Router $router = null, array $metadata = []): Session
    {
        // Get the best available router if none specified
        if (!$router) {
            $router = $this->getBestAvailableRouter();
            if (!$router) {
                throw new Exception('No available routers found');
            }
        }

        // Check if user already has active session
        $existingSession = $user->activeSessions()->first();
        if ($existingSession && !$plan->max_devices > 1) {
            throw new Exception('User already has an active session');
        }

        // Create session record
        $session = Session::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'router_id' => $router->id,
            'mac_address' => $metadata['mac_address'] ?? $this->generateMockMacAddress(),
            'ip_address' => $metadata['ip_address'] ?? request()->ip(),
            'user_agent' => $metadata['user_agent'] ?? request()->userAgent(),
            'started_at' => now(),
            'status' => Session::STATUS_ACTIVE,
            'location' => $router->location,
        ]);

        try {
            // Add user to router hotspot
            if ($this->routerService->addHotspotUser($router, $user, $session)) {
                Log::info('Session created successfully', [
                    'session_id' => $session->id,
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'router_id' => $router->id,
                ]);
            } else {
                throw new Exception('Failed to add user to router hotspot');
            }
        } catch (Exception $e) {
            $session->delete();
            throw $e;
        }

        return $session;
    }

    /**
     * Terminate session
     */
    public function terminateSession(Session $session, string $reason = Session::TERMINATION_SYSTEM): bool
    {
        try {
            // Remove user from router
            if ($session->router) {
                $this->routerService->removeHotspotUser($session->router, $session);
            }

            // Update session record
            $session->terminate($reason);

            Log::info('Session terminated', [
                'session_id' => $session->id,
                'user_id' => $session->user_id,
                'reason' => $reason,
                'duration' => $session->getCurrentDuration(),
                'data_used' => $session->data_used_mb,
            ]);

            return true;
        } catch (Exception $e) {
            Log::error('Failed to terminate session', [
                'session_id' => $session->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Update session usage
     */
    public function updateSessionUsage(Session $session, int $dataUsedMb): bool
    {
        try {
            $session->updateDataUsage($dataUsedMb);

            // Check if limits are exceeded
            if ($session->shouldTerminate()) {
                $this->terminateSession($session, Session::TERMINATION_DATA_LIMIT);
                return true;
            }

            // Update router limits if needed
            if ($session->router) {
                $this->routerService->updateUserLimits($session->router, $session);
            }

            return true;
        } catch (Exception $e) {
            Log::error('Failed to update session usage', [
                'session_id' => $session->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Monitor and enforce session limits
     */
    public function enforceSessionLimits(): void
    {
        $activeSessions = Session::active()->with(['plan', 'router'])->get();

        foreach ($activeSessions as $session) {
            try {
                // Check time limit
                if ($session->plan->duration_minutes && 
                    $session->getCurrentDuration() >= $session->plan->duration_minutes) {
                    $this->terminateSession($session, Session::TERMINATION_TIME_LIMIT);
                    continue;
                }

                // Check data limit
                if ($session->plan->data_limit_mb && 
                    $session->data_used_mb >= $session->plan->data_limit_mb) {
                    $this->terminateSession($session, Session::TERMINATION_DATA_LIMIT);
                    continue;
                }

                // Update session duration
                $session->update(['duration_minutes' => $session->getCurrentDuration()]);

                // Send usage alerts if needed
                $this->sendUsageAlerts($session);

            } catch (Exception $e) {
                Log::error('Session enforcement failed', [
                    'session_id' => $session->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Send usage alerts to users
     */
    private function sendUsageAlerts(Session $session): void
    {
        $timeUsage = $session->getTimeUsagePercentage();
        $dataUsage = $session->getDataUsagePercentage();

        // Send alert at 80% usage
        if (($timeUsage >= 80 || $dataUsage >= 80) && !$this->alertSent($session, 80)) {
            $this->sendAlert($session, 80);
        }

        // Send alert at 90% usage
        if (($timeUsage >= 90 || $dataUsage >= 90) && !$this->alertSent($session, 90)) {
            $this->sendAlert($session, 90);
        }
    }

    /**
     * Check if alert was already sent
     */
    private function alertSent(Session $session, int $percentage): bool
    {
        // This would check cache or database for sent alerts
        return cache()->has("alert_sent_{$session->id}_{$percentage}");
    }

    /**
     * Send usage alert
     */
    private function sendAlert(Session $session, int $percentage): void
    {
        // Mark alert as sent
        cache()->put("alert_sent_{$session->id}_{$percentage}", true, now()->addHours(1));

        // Send notification (email, SMS, etc.)
        // This would integrate with notification service
        Log::info('Usage alert sent', [
            'session_id' => $session->id,
            'user_id' => $session->user_id,
            'percentage' => $percentage,
        ]);
    }

    /**
     * Get active sessions for a router
     */
    public function getActiveSessionsForRouter(Router $router): \Illuminate\Database\Eloquent\Collection
    {
        return Session::active()
            ->where('router_id', $router->id)
            ->with(['user', 'plan'])
            ->get();
    }

    /**
     * Get session statistics
     */
    public function getSessionStatistics(\Carbon\Carbon $startDate = null, \Carbon\Carbon $endDate = null): array
    {
        $query = Session::query();

        if ($startDate) {
            $query->where('started_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('started_at', '<=', $endDate);
        }

        $sessions = $query->get();

        return [
            'total_sessions' => $sessions->count(),
            'active_sessions' => $sessions->where('status', Session::STATUS_ACTIVE)->count(),
            'completed_sessions' => $sessions->where('status', Session::STATUS_EXPIRED)->count(),
            'terminated_sessions' => $sessions->where('status', Session::STATUS_TERMINATED)->count(),
            'total_duration_minutes' => $sessions->sum('duration_minutes'),
            'total_data_used_mb' => $sessions->sum('data_used_mb'),
            'average_session_duration' => $sessions->avg('duration_minutes'),
            'average_data_usage' => $sessions->avg('data_used_mb'),
        ];
    }

    /**
     * Get best available router
     */
    private function getBestAvailableRouter(): ?Router
    {
        return Router::active()
            ->orderBy('last_seen_at', 'desc')
            ->first();
    }

    /**
     * Generate mock MAC address for testing
     */
    private function generateMockMacAddress(): string
    {
        return sprintf(
            '%02x:%02x:%02x:%02x:%02x:%02x',
            mt_rand(0, 255),
            mt_rand(0, 255),
            mt_rand(0, 255),
            mt_rand(0, 255),
            mt_rand(0, 255),
            mt_rand(0, 255)
        );
    }

    /**
     * Cleanup expired sessions
     */
    public function cleanupExpiredSessions(): int
    {
        $expiredSessions = Session::active()
            ->whereRaw('started_at + INTERVAL duration_minutes MINUTE < NOW()')
            ->orWhere('started_at', '<', now()->subHours(24)) // Force cleanup after 24 hours
            ->get();

        $cleaned = 0;

        foreach ($expiredSessions as $session) {
            if ($this->terminateSession($session, Session::TERMINATION_SYSTEM)) {
                $cleaned++;
            }
        }

        Log::info('Expired sessions cleaned up', ['count' => $cleaned]);

        return $cleaned;
    }

    /**
     * Sync sessions with router
     */
    public function syncSessionsWithRouter(Router $router): void
    {
        try {
            $routerSessions = $this->routerService->getActiveSessions($router);
            $dbSessions = $this->getActiveSessionsForRouter($router);

            // Find sessions that exist in DB but not on router
            foreach ($dbSessions as $dbSession) {
                $found = false;
                foreach ($routerSessions as $routerSession) {
                    if (isset($routerSession['user']) && $routerSession['user'] === $dbSession->id) {
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    // Session not found on router, terminate it
                    $this->terminateSession($dbSession, Session::TERMINATION_SYSTEM);
                }
            }

            Log::info('Sessions synced with router', [
                'router_id' => $router->id,
                'router_sessions' => count($routerSessions),
                'db_sessions' => $dbSessions->count(),
            ]);

        } catch (Exception $e) {
            Log::error('Failed to sync sessions with router', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get session usage report
     */
    public function getUsageReport(User $user, \Carbon\Carbon $startDate = null, \Carbon\Carbon $endDate = null): array
    {
        $query = $user->sessions();

        if ($startDate) {
            $query->where('started_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('started_at', '<=', $endDate);
        }

        $sessions = $query->with('plan')->get();

        return [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'period' => [
                'start' => $startDate?->toDateString(),
                'end' => $endDate?->toDateString(),
            ],
            'summary' => [
                'total_sessions' => $sessions->count(),
                'total_duration_minutes' => $sessions->sum('duration_minutes'),
                'total_data_used_mb' => $sessions->sum('data_used_mb'),
                'active_sessions' => $sessions->where('status', Session::STATUS_ACTIVE)->count(),
            ],
            'sessions' => $sessions->map(function ($session) {
                return [
                    'id' => $session->id,
                    'plan_name' => $session->plan->name,
                    'started_at' => $session->started_at->toISOString(),
                    'ended_at' => $session->ended_at?->toISOString(),
                    'duration_minutes' => $session->duration_minutes,
                    'data_used_mb' => $session->data_used_mb,
                    'status' => $session->status,
                ];
            }),
        ];
    }
}
