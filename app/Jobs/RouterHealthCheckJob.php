<?php

namespace App\Jobs;

use App\Models\Router;
use App\Services\RouterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RouterHealthCheckJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 2;

    /**
     * Execute the router health check job.
     */
    public function handle(RouterService $routerService): void
    {
        Log::info('RouterHealthCheckJob: Starting router health checks');

        $routers = Router::where('is_active', true)->get();
        $healthStats = [
            'total_routers' => $routers->count(),
            'healthy_routers' => 0,
            'unhealthy_routers' => 0,
            'offline_routers' => 0,
        ];

        foreach ($routers as $router) {
            try {
                $health = $this->checkRouterHealth($router, $routerService);
                $this->updateRouterHealth($router, $health);

                if ($health['status'] === 'healthy') {
                    $healthStats['healthy_routers']++;
                } elseif ($health['status'] === 'unhealthy') {
                    $healthStats['unhealthy_routers']++;
                } else {
                    $healthStats['offline_routers']++;
                }

                // Send alert if router is having issues
                if ($health['status'] !== 'healthy') {
                    $this->sendRouterAlert($router, $health);
                }

            } catch (\Exception $e) {
                $healthStats['offline_routers']++;
                
                Log::error("RouterHealthCheckJob: Failed to check router {$router->name}", [
                    'router_id' => $router->id,
                    'error' => $e->getMessage(),
                ]);

                // Mark router as offline
                $router->update([
                    'last_seen_at' => null,
                    'configuration' => array_merge($router->configuration ?? [], [
                        'health_status' => 'offline',
                        'last_health_check' => Carbon::now()->toISOString(),
                        'health_error' => $e->getMessage(),
                    ]),
                ]);
            }
        }

        Log::info('RouterHealthCheckJob: Health check completed', $healthStats);

        // Store health statistics
        $this->storeHealthStatistics($healthStats);
    }

    /**
     * Check individual router health.
     */
    private function checkRouterHealth(Router $router, RouterService $routerService): array
    {
        $startTime = microtime(true);
        $health = [
            'status' => 'healthy',
            'response_time_ms' => 0,
            'active_sessions' => 0,
            'cpu_usage' => 0,
            'memory_usage' => 0,
            'uptime_seconds' => 0,
            'issues' => [],
        ];

        try {
            // Test connection and get basic info
            $info = $routerService->getRouterInfo($router);
            $health['response_time_ms'] = round((microtime(true) - $startTime) * 1000, 2);

            if (!$info) {
                $health['status'] = 'offline';
                $health['issues'][] = 'No response from router';
                return $health;
            }

            // Check response time
            if ($health['response_time_ms'] > 5000) { // 5 seconds
                $health['status'] = 'unhealthy';
                $health['issues'][] = 'High response time';
            }

            // Get system resources
            $resources = $routerService->getRouterResources($router);
            if ($resources) {
                $health['cpu_usage'] = $resources['cpu_usage'] ?? 0;
                $health['memory_usage'] = $resources['memory_usage'] ?? 0;
                $health['uptime_seconds'] = $resources['uptime_seconds'] ?? 0;

                // Check resource usage thresholds
                if ($health['cpu_usage'] > 90) {
                    $health['status'] = 'unhealthy';
                    $health['issues'][] = 'High CPU usage';
                }

                if ($health['memory_usage'] > 90) {
                    $health['status'] = 'unhealthy';
                    $health['issues'][] = 'High memory usage';
                }
            }

            // Get active sessions count
            $activeSessions = $routerService->getActiveSessionsCount($router);
            $health['active_sessions'] = $activeSessions ?? 0;

            // Check for too many active sessions
            $maxSessions = $router->configuration['max_sessions'] ?? 1000;
            if ($health['active_sessions'] > $maxSessions * 0.9) {
                $health['status'] = 'unhealthy';
                $health['issues'][] = 'Near session limit';
            }

            Log::info("RouterHealthCheckJob: Router {$router->name} health check", [
                'status' => $health['status'],
                'response_time' => $health['response_time_ms'],
                'active_sessions' => $health['active_sessions'],
                'issues' => $health['issues'],
            ]);

        } catch (\Exception $e) {
            $health['status'] = 'offline';
            $health['issues'][] = 'Connection failed: ' . $e->getMessage();
            throw $e;
        }

        return $health;
    }

    /**
     * Update router health information.
     */
    private function updateRouterHealth(Router $router, array $health): void
    {
        $configuration = $router->configuration ?? [];
        $configuration['health_status'] = $health['status'];
        $configuration['last_health_check'] = Carbon::now()->toISOString();
        $configuration['response_time_ms'] = $health['response_time_ms'];
        $configuration['active_sessions'] = $health['active_sessions'];
        $configuration['cpu_usage'] = $health['cpu_usage'];
        $configuration['memory_usage'] = $health['memory_usage'];
        $configuration['uptime_seconds'] = $health['uptime_seconds'];
        $configuration['health_issues'] = $health['issues'];

        $router->update([
            'last_seen_at' => $health['status'] !== 'offline' ? Carbon::now() : null,
            'configuration' => $configuration,
        ]);
    }

    /**
     * Send router alert notification.
     */
    private function sendRouterAlert(Router $router, array $health): void
    {
        // Only send alert if status changed or hasn't been alerted recently
        $lastAlert = $router->configuration['last_alert_sent'] ?? null;
        $alertCooldown = 30; // minutes

        if (!$lastAlert || Carbon::parse($lastAlert)->addMinutes($alertCooldown)->isPast()) {
            NotificationJob::dispatch('router_alert', [
                'router_id' => $router->id,
                'router_name' => $router->name,
                'location' => $router->location,
                'status' => $health['status'],
                'issues' => $health['issues'],
                'response_time' => $health['response_time_ms'],
            ])->onQueue('high');

            // Update last alert timestamp
            $configuration = $router->configuration ?? [];
            $configuration['last_alert_sent'] = Carbon::now()->toISOString();
            $router->update(['configuration' => $configuration]);

            Log::warning("RouterHealthCheckJob: Alert sent for router {$router->name}", [
                'status' => $health['status'],
                'issues' => $health['issues'],
            ]);
        }
    }

    /**
     * Store health statistics for reporting.
     */
    private function storeHealthStatistics(array $stats): void
    {
        try {
            $filename = 'health_stats/router_health_' . Carbon::now()->format('Y-m-d_H-i') . '.json';
            $data = [
                'timestamp' => Carbon::now()->toISOString(),
                'statistics' => $stats,
            ];

            \Storage::disk('local')->put($filename, json_encode($data));
        } catch (\Exception $e) {
            Log::warning('RouterHealthCheckJob: Failed to store health statistics', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('RouterHealthCheckJob: Health check job failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
