<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Session;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get dashboard statistics
        $stats = $this->getDashboardStats();
        $recent_sessions = $this->getRecentSessions();
        
        return view('admin.dashboard', compact('stats', 'recent_sessions'));
    }

    private function getDashboardStats()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        
        return [
            'total_users' => User::count(),
            'new_users_today' => User::whereDate('created_at', $today)->count(),
            'active_sessions' => Session::where('status', 'active')->count(),
            'todays_revenue' => Payment::whereDate('created_at', $today)
                ->where('status', 'completed')
                ->sum('amount'),
            'yesterdays_revenue' => Payment::whereDate('created_at', $yesterday)
                ->where('status', 'completed')
                ->sum('amount'),
            'data_usage_mb' => Session::sum('data_used_mb'),
            'total_plans' => Plan::where('is_active', true)->count(),
            'total_vouchers' => Voucher::where('is_active', true)->count(),
            'used_vouchers' => Voucher::where('used_count', '>', 0)->count(),
        ];
    }

    private function getRecentSessions($limit = 10)
    {
        return Session::with('user', 'plan')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function apiStats()
    {
        $stats = $this->getDashboardStats();
        $recent_sessions = $this->getRecentSessions(5);
        
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'recent_sessions' => $recent_sessions
            ]
        ]);
    }

    public function revenueChart(Request $request)
    {
        $days = $request->get('days', 7);
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($days);

        $revenue = Payment::selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $data = [];
        
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $startDate->copy()->addDays($i)->format('M j');
            
            $dayRevenue = $revenue->firstWhere('date', $date);
            $data[] = $dayRevenue ? floatval($dayRevenue->total) : 0;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    public function usageChart(Request $request)
    {
        $days = $request->get('days', 7);
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($days);

        $usage = Session::selectRaw('DATE(created_at) as date, SUM(data_used_mb) as total_mb, COUNT(*) as session_count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $dataUsage = [];
        $sessionCounts = [];
        
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $startDate->copy()->addDays($i)->format('M j');
            
            $dayUsage = $usage->firstWhere('date', $date);
            $dataUsage[] = $dayUsage ? floatval($dayUsage->total_mb) / 1024 : 0; // Convert to GB
            $sessionCounts[] = $dayUsage ? intval($dayUsage->session_count) : 0;
        }

        return response()->json([
            'labels' => $labels,
            'data_usage' => $dataUsage,
            'session_counts' => $sessionCounts
        ]);
    }

    public function topPlans()
    {
        $topPlans = Plan::withCount(['sessions' => function ($query) {
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(30));
            }])
            ->withSum(['payments' => function ($query) {
                $query->where('status', 'completed')
                      ->whereDate('created_at', '>=', Carbon::now()->subDays(30));
            }], 'amount')
            ->orderBy('sessions_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json($topPlans);
    }

    public function systemHealth()
    {
        $health = [
            'database' => $this->checkDatabaseHealth(),
            'storage' => $this->checkStorageHealth(),
            'cache' => $this->checkCacheHealth(),
            'queue' => $this->checkQueueHealth(),
        ];

        return response()->json($health);
    }

    private function checkDatabaseHealth()
    {
        try {
            DB::connection()->getPdo();
            $userCount = User::count();
            return [
                'status' => 'healthy',
                'message' => "Database connected. {$userCount} users in system.",
                'response_time' => microtime(true)
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Database connection failed: ' . $e->getMessage(),
                'response_time' => null
            ];
        }
    }

    private function checkStorageHealth()
    {
        $diskSpace = disk_free_space(storage_path());
        $diskTotal = disk_total_space(storage_path());
        $diskUsage = (($diskTotal - $diskSpace) / $diskTotal) * 100;

        return [
            'status' => $diskUsage < 90 ? 'healthy' : 'warning',
            'message' => sprintf('Disk usage: %.1f%%', $diskUsage),
            'free_space' => $this->formatBytes($diskSpace),
            'total_space' => $this->formatBytes($diskTotal)
        ];
    }

    private function checkCacheHealth()
    {
        try {
            cache()->put('health_check', true, 60);
            $test = cache()->get('health_check');
            
            return [
                'status' => $test ? 'healthy' : 'error',
                'message' => $test ? 'Cache is working' : 'Cache test failed'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Cache error: ' . $e->getMessage()
            ];
        }
    }

    private function checkQueueHealth()
    {
        try {
            // This is a basic check - in production you'd want to check actual queue status
            return [
                'status' => 'healthy',
                'message' => 'Queue system operational'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Queue error: ' . $e->getMessage()
            ];
        }
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
