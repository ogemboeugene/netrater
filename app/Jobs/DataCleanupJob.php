<?php

namespace App\Jobs;

use App\Models\Session;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DataCleanupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600; // 1 hour
    public int $tries = 2;

    /**
     * Execute the data cleanup job.
     */
    public function handle(): void
    {
        Log::info('DataCleanupJob: Starting data cleanup process');

        $cleanupStats = [
            'old_sessions_deleted' => 0,
            'old_payments_archived' => 0,
            'expired_vouchers_cleaned' => 0,
            'old_logs_deleted' => 0,
            'temp_files_deleted' => 0,
        ];

        try {
            // Clean old completed sessions (older than 1 year)
            $cleanupStats['old_sessions_deleted'] = $this->cleanOldSessions();

            // Archive old payments (older than 2 years)
            $cleanupStats['old_payments_archived'] = $this->archiveOldPayments();

            // Clean expired vouchers (older than 6 months after expiry)
            $cleanupStats['expired_vouchers_cleaned'] = $this->cleanExpiredVouchers();

            // Clean old log files
            $cleanupStats['old_logs_deleted'] = $this->cleanOldLogs();

            // Clean temporary files
            $cleanupStats['temp_files_deleted'] = $this->cleanTempFiles();

            // Optimize database tables
            $this->optimizeDatabaseTables();

            Log::info('DataCleanupJob: Cleanup completed successfully', $cleanupStats);

        } catch (\Exception $e) {
            Log::error('DataCleanupJob: Cleanup failed', [
                'error' => $e->getMessage(),
                'stats' => $cleanupStats,
            ]);
            throw $e;
        }
    }

    /**
     * Clean old completed sessions.
     */
    private function cleanOldSessions(): int
    {
        $oneYearAgo = Carbon::now()->subYear();
        
        // First, backup sessions to storage before deletion
        $oldSessions = Session::where('status', '!=', 'active')
            ->where('updated_at', '<', $oneYearAgo)
            ->get();

        if ($oldSessions->isNotEmpty()) {
            $this->backupSessions($oldSessions);
        }

        // Delete old sessions
        $deletedCount = Session::where('status', '!=', 'active')
            ->where('updated_at', '<', $oneYearAgo)
            ->delete();

        Log::info("DataCleanupJob: Deleted {$deletedCount} old sessions");
        return $deletedCount;
    }

    /**
     * Archive old payments.
     */
    private function archiveOldPayments(): int
    {
        $twoYearsAgo = Carbon::now()->subYears(2);
        
        // Archive old payments to storage
        $oldPayments = Payment::where('created_at', '<', $twoYearsAgo)
            ->with(['user', 'plan'])
            ->get();

        if ($oldPayments->isNotEmpty()) {
            $this->backupPayments($oldPayments);
        }

        // Keep payments in database for now, just mark them as archived
        $archivedCount = Payment::where('created_at', '<', $twoYearsAgo)
            ->whereNull('archived_at')
            ->update(['archived_at' => Carbon::now()]);

        Log::info("DataCleanupJob: Archived {$archivedCount} old payments");
        return $archivedCount;
    }

    /**
     * Clean expired vouchers.
     */
    private function cleanExpiredVouchers(): int
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        
        // Delete vouchers that expired more than 6 months ago
        $deletedCount = DB::table('vouchers')
            ->where('expires_at', '<', $sixMonthsAgo)
            ->where('is_active', false)
            ->delete();

        Log::info("DataCleanupJob: Deleted {$deletedCount} expired vouchers");
        return $deletedCount;
    }

    /**
     * Clean old log files.
     */
    private function cleanOldLogs(): int
    {
        $logPath = storage_path('logs');
        $thirtyDaysAgo = Carbon::now()->subDays(30)->timestamp;
        $deletedCount = 0;

        if (is_dir($logPath)) {
            $files = glob($logPath . '/*.log*');
            
            foreach ($files as $file) {
                if (is_file($file) && filemtime($file) < $thirtyDaysAgo) {
                    if (unlink($file)) {
                        $deletedCount++;
                    }
                }
            }
        }

        Log::info("DataCleanupJob: Deleted {$deletedCount} old log files");
        return $deletedCount;
    }

    /**
     * Clean temporary files.
     */
    private function cleanTempFiles(): int
    {
        $deletedCount = 0;
        $oneDayAgo = Carbon::now()->subDay();

        // Clean Laravel cache files
        $tempDirs = [
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('app/temp'),
        ];

        foreach ($tempDirs as $dir) {
            if (is_dir($dir)) {
                $files = glob($dir . '/*');
                foreach ($files as $file) {
                    if (is_file($file) && Carbon::createFromTimestamp(filemtime($file))->lt($oneDayAgo)) {
                        if (unlink($file)) {
                            $deletedCount++;
                        }
                    }
                }
            }
        }

        // Clean uploaded temp files
        $tempFiles = Storage::disk('local')->files('temp');
        foreach ($tempFiles as $file) {
            $lastModified = Storage::disk('local')->lastModified($file);
            if (Carbon::createFromTimestamp($lastModified)->lt($oneDayAgo)) {
                Storage::disk('local')->delete($file);
                $deletedCount++;
            }
        }

        Log::info("DataCleanupJob: Deleted {$deletedCount} temporary files");
        return $deletedCount;
    }

    /**
     * Optimize database tables.
     */
    private function optimizeDatabaseTables(): void
    {
        try {
            // PostgreSQL-specific optimization
            DB::statement('VACUUM ANALYZE sessions');
            DB::statement('VACUUM ANALYZE payments');
            DB::statement('VACUUM ANALYZE users');
            DB::statement('VACUUM ANALYZE activity_log');

            Log::info('DataCleanupJob: Database tables optimized');
        } catch (\Exception $e) {
            Log::warning('DataCleanupJob: Database optimization failed', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Backup sessions to storage.
     */
    private function backupSessions($sessions): void
    {
        $backup = [
            'backup_date' => Carbon::now()->toISOString(),
            'type' => 'sessions',
            'count' => $sessions->count(),
            'data' => $sessions->toArray(),
        ];

        $filename = 'backups/sessions_' . Carbon::now()->format('Y-m-d_H-i-s') . '.json';
        Storage::disk('local')->put($filename, json_encode($backup, JSON_PRETTY_PRINT));

        Log::info("DataCleanupJob: Backed up {$sessions->count()} sessions to {$filename}");
    }

    /**
     * Backup payments to storage.
     */
    private function backupPayments($payments): void
    {
        $backup = [
            'backup_date' => Carbon::now()->toISOString(),
            'type' => 'payments',
            'count' => $payments->count(),
            'data' => $payments->toArray(),
        ];

        $filename = 'backups/payments_' . Carbon::now()->format('Y-m-d_H-i-s') . '.json';
        Storage::disk('local')->put($filename, json_encode($backup, JSON_PRETTY_PRINT));

        Log::info("DataCleanupJob: Backed up {$payments->count()} payments to {$filename}");
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('DataCleanupJob: Data cleanup failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
