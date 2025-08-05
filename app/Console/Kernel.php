<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Background Jobs Scheduling
        
        // Session expiry check - every 5 minutes
        $schedule->job(\App\Jobs\SessionExpiryJob::class)
            ->everyFiveMinutes()
            ->name('session-expiry')
            ->withoutOverlapping(10)
            ->onFailure(function () {
                \Log::error('SessionExpiryJob scheduled task failed');
            });

        // Usage tracking - every minute
        $schedule->job(\App\Jobs\UsageTrackingJob::class)
            ->everyMinute()
            ->name('usage-tracking')
            ->withoutOverlapping(5)
            ->onFailure(function () {
                \Log::error('UsageTrackingJob scheduled task failed');
            });

        // Router health check - every 10 minutes
        $schedule->job(\App\Jobs\RouterHealthCheckJob::class)
            ->everyTenMinutes()
            ->name('router-health-check')
            ->withoutOverlapping(15)
            ->onFailure(function () {
                \Log::error('RouterHealthCheckJob scheduled task failed');
            });

        // Daily reports generation - at 2 AM daily
        $schedule->job(\App\Jobs\ReportGenerationJob::class, ['daily'])
            ->dailyAt('02:00')
            ->name('daily-reports')
            ->withoutOverlapping(60)
            ->onFailure(function () {
                \Log::error('Daily ReportGenerationJob scheduled task failed');
            });

        // Weekly reports generation - Mondays at 3 AM
        $schedule->job(\App\Jobs\ReportGenerationJob::class, ['weekly'])
            ->weeklyOn(1, '03:00')
            ->name('weekly-reports')
            ->withoutOverlapping(120)
            ->onFailure(function () {
                \Log::error('Weekly ReportGenerationJob scheduled task failed');
            });

        // Monthly reports generation - first day of month at 4 AM
        $schedule->job(\App\Jobs\ReportGenerationJob::class, ['monthly'])
            ->monthlyOn(1, '04:00')
            ->name('monthly-reports')
            ->withoutOverlapping(180)
            ->onFailure(function () {
                \Log::error('Monthly ReportGenerationJob scheduled task failed');
            });

        // Data cleanup - every 6 hours
        $schedule->job(\App\Jobs\DataCleanupJob::class)
            ->everySixHours()
            ->name('data-cleanup')
            ->withoutOverlapping(30)
            ->onFailure(function () {
                \Log::error('DataCleanupJob scheduled task failed');
            });

        // System maintenance commands
        
        // Clear application cache - daily at midnight
        $schedule->command('cache:clear')
            ->daily()
            ->name('cache-clear')
            ->onFailure(function () {
                \Log::warning('Cache clear scheduled task failed');
            });

        // Clear expired password reset tokens - daily
        $schedule->command('auth:clear-resets')
            ->daily()
            ->name('auth-clear-resets')
            ->onFailure(function () {
                \Log::warning('Auth clear resets scheduled task failed');
            });

        // Queue maintenance - restart queue workers every hour
        $schedule->command('queue:restart')
            ->hourly()
            ->name('queue-restart')
            ->onFailure(function () {
                \Log::warning('Queue restart scheduled task failed');
            });

        // Database backup - daily at 1 AM (if backup command exists)
        $schedule->command('backup:run --only-db')
            ->dailyAt('01:00')
            ->name('database-backup')
            ->onFailure(function () {
                \Log::error('Database backup scheduled task failed');
            })
            ->skip(function () {
                // Skip if backup command doesn't exist
                return !\Artisan::has('backup:run');
            });

        // Log rotation - weekly on Sunday at 5 AM
        $schedule->call(function () {
            $this->rotateLogs();
        })
            ->weeklyOn(0, '05:00')
            ->name('log-rotation')
            ->onFailure(function () {
                \Log::warning('Log rotation scheduled task failed');
            });

        // Health check ping - every 30 minutes
        $schedule->call(function () {
            $this->performHealthCheck();
        })
            ->everyThirtyMinutes()
            ->name('health-check-ping')
            ->onFailure(function () {
                \Log::warning('Health check ping scheduled task failed');
            });
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Rotate application logs to prevent disk space issues.
     */
    private function rotateLogs(): void
    {
        try {
            $logPath = storage_path('logs');
            $files = glob($logPath . '/laravel-*.log');
            
            // Keep only last 30 days of logs
            $cutoffDate = now()->subDays(30);
            
            foreach ($files as $file) {
                $fileDate = \Carbon\Carbon::createFromTimestamp(filemtime($file));
                
                if ($fileDate->isBefore($cutoffDate)) {
                    unlink($file);
                    \Log::info('Rotated old log file: ' . basename($file));
                }
            }
            
            // Compress large current log files
            $currentLog = $logPath . '/laravel.log';
            if (file_exists($currentLog) && filesize($currentLog) > 100 * 1024 * 1024) { // 100MB
                $timestamp = now()->format('Y-m-d_H-i-s');
                $archiveName = $logPath . "/laravel-{$timestamp}.log";
                
                rename($currentLog, $archiveName);
                touch($currentLog);
                
                \Log::info('Archived large log file to: ' . basename($archiveName));
            }
            
        } catch (\Exception $e) {
            \Log::error('Log rotation failed: ' . $e->getMessage());
        }
    }

    /**
     * Perform basic health check and log system status.
     */
    private function performHealthCheck(): void
    {
        try {
            $health = [
                'timestamp' => now()->toISOString(),
                'database' => $this->checkDatabaseHealth(),
                'redis' => $this->checkRedisHealth(),
                'queue' => $this->checkQueueHealth(),
                'storage' => $this->checkStorageHealth(),
            ];

            // Log health status
            $issues = array_filter($health, fn($status, $key) => 
                $key !== 'timestamp' && $status === false, ARRAY_FILTER_USE_BOTH);

            if (empty($issues)) {
                \Log::info('System health check: All systems operational', $health);
            } else {
                \Log::warning('System health check: Issues detected', [
                    'health' => $health,
                    'issues' => array_keys($issues),
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Health check failed: ' . $e->getMessage());
        }
    }

    /**
     * Check database connectivity.
     */
    private function checkDatabaseHealth(): bool
    {
        try {
            \DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check Redis connectivity.
     */
    private function checkRedisHealth(): bool
    {
        try {
            \Redis::ping();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check queue system health.
     */
    private function checkQueueHealth(): bool
    {
        try {
            // Check if queue workers are running (basic check)
            $queueSize = \Queue::size();
            return $queueSize !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check storage disk space.
     */
    private function checkStorageHealth(): bool
    {
        try {
            $storagePath = storage_path();
            $freeBytes = disk_free_space($storagePath);
            $totalBytes = disk_total_space($storagePath);
            
            if ($freeBytes === false || $totalBytes === false) {
                return false;
            }
            
            $freePercentage = ($freeBytes / $totalBytes) * 100;
            
            // Consider healthy if more than 10% free space
            return $freePercentage > 10;
            
        } catch (\Exception $e) {
            return false;
        }
    }
}
