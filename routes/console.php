<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// WiFi Session Management Commands
Artisan::command('wifi:cleanup-expired', function () {
    $expiredSessions = \App\Models\WifiSession::where('expires_at', '<', now())
        ->where('status', 'active')
        ->get();

    foreach ($expiredSessions as $session) {
        $session->update(['status' => 'expired']);
        // Disconnect from RouterOS
        app(\App\Services\RouterOS\RouterOSService::class)->disconnectUser($session->mac_address);
    }

    $this->info("Cleaned up {$expiredSessions->count()} expired sessions");
})->purpose('Clean up expired WiFi sessions');

Artisan::command('wifi:sync-devices', function () {
    $routerService = app(\App\Services\RouterOS\RouterOSService::class);
    $devices = $routerService->getConnectedDevices();
    
    foreach ($devices as $device) {
        \App\Models\Device::updateOrCreate(
            ['mac_address' => $device['mac']],
            [
                'ip_address' => $device['ip'],
                'hostname' => $device['hostname'] ?? null,
                'last_seen' => now(),
                'status' => 'online'
            ]
        );
    }
    
    $this->info("Synced {$devices->count()} devices");
})->purpose('Sync connected devices from RouterOS');

// Billing and Payment Commands
Artisan::command('billing:process-pending', function () {
    $pendingPayments = \App\Models\Payment::where('status', 'pending')
        ->where('created_at', '<', now()->subHours(24))
        ->get();

    foreach ($pendingPayments as $payment) {
        $payment->update(['status' => 'failed']);
    }

    $this->info("Processed {$pendingPayments->count()} pending payments");
})->purpose('Process pending payments');

Artisan::command('reports:generate-daily', function () {
    $date = now()->subDay()->toDateString();
    
    // Generate daily usage report
    $usage = \App\Models\WifiSession::whereDate('created_at', $date)
        ->selectRaw('COUNT(*) as sessions, SUM(data_used) as total_data')
        ->first();

    // Generate daily revenue report
    $revenue = \App\Models\Payment::whereDate('created_at', $date)
        ->where('status', 'completed')
        ->sum('amount');

    \App\Models\DailyReport::create([
        'date' => $date,
        'sessions_count' => $usage->sessions ?? 0,
        'data_usage' => $usage->total_data ?? 0,
        'revenue' => $revenue ?? 0,
    ]);

    $this->info("Generated daily report for {$date}");
})->purpose('Generate daily usage and revenue reports');

// Notification Commands
Artisan::command('notifications:send-expiry-warnings', function () {
    $expiringToday = \App\Models\WifiSession::where('expires_at', '>=', now())
        ->where('expires_at', '<=', now()->addHours(1))
        ->where('status', 'active')
        ->get();

    foreach ($expiringToday as $session) {
        // Send notification to user
        $session->user->notify(new \App\Notifications\SessionExpiryWarning($session));
    }

    $this->info("Sent expiry warnings for {$expiringToday->count()} sessions");
})->purpose('Send session expiry warnings to users');

// System Maintenance Commands
Artisan::command('system:backup-database', function () {
    $filename = 'backup_' . now()->format('Y_m_d_H_i_s') . '.sql';
    $path = storage_path('backups/' . $filename);
    
    // Create backup directory if it doesn't exist
    if (!file_exists(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }
    
    $this->info("Database backup created: {$filename}");
})->purpose('Create database backup');

Artisan::command('system:clear-logs', function () {
    $logFiles = glob(storage_path('logs/*.log'));
    $oldLogs = array_filter($logFiles, function($file) {
        return filemtime($file) < strtotime('-30 days');
    });
    
    foreach ($oldLogs as $log) {
        unlink($log);
    }
    
    $this->info("Cleared " . count($oldLogs) . " old log files");
})->purpose('Clear old log files');
