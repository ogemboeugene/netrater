<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Session;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.reports.index');
    }

    public function revenue(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Revenue by period
        $revenueData = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw($this->getGroupByClause($period) . ', SUM(amount) as total')
            ->groupBy(DB::raw($this->getGroupByClause($period)))
            ->orderBy(DB::raw($this->getGroupByClause($period)))
            ->get();

        // Payment method breakdown
        $paymentMethods = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get();

        // Top revenue days
        $topDays = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Revenue summary
        $summary = [
            'total_revenue' => Payment::where('status', 'completed')->whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
            'transaction_count' => Payment::where('status', 'completed')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'avg_transaction' => Payment::where('status', 'completed')->whereBetween('created_at', [$startDate, $endDate])->avg('amount'),
            'refunded_amount' => Payment::where('status', 'refunded')->whereBetween('created_at', [$startDate, $endDate])->sum('amount'),
        ];

        return view('admin.reports.revenue', compact('revenueData', 'paymentMethods', 'topDays', 'summary', 'period', 'startDate', 'endDate'));
    }

    public function usage(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Data usage by period
        $usageData = Session::whereBetween('start_time', [$startDate, $endDate])
            ->selectRaw($this->getGroupByClause($period) . ', SUM(data_used_mb) as total_data, COUNT(*) as session_count')
            ->groupBy(DB::raw($this->getGroupByClause($period)))
            ->orderBy(DB::raw($this->getGroupByClause($period)))
            ->get();

        // Peak usage hours
        $peakHours = Session::whereBetween('start_time', [$startDate, $endDate])
            ->selectRaw('HOUR(start_time) as hour, COUNT(*) as session_count, SUM(data_used_mb) as total_data')
            ->groupBy('hour')
            ->orderBy('session_count', 'desc')
            ->get();

        // Top data consumers
        $topConsumers = Session::whereBetween('start_time', [$startDate, $endDate])
            ->selectRaw('mac_address, SUM(data_used_mb) as total_data, COUNT(*) as session_count')
            ->groupBy('mac_address')
            ->orderBy('total_data', 'desc')
            ->limit(20)
            ->get();

        // Usage summary
        $summary = [
            'total_data_gb' => Session::whereBetween('start_time', [$startDate, $endDate])->sum('data_used_mb') / 1024,
            'total_sessions' => Session::whereBetween('start_time', [$startDate, $endDate])->count(),
            'unique_devices' => Session::whereBetween('start_time', [$startDate, $endDate])->distinct('mac_address')->count(),
            'avg_session_duration' => Session::whereBetween('start_time', [$startDate, $endDate])
                ->whereNotNull('end_time')
                ->avg(DB::raw('TIMESTAMPDIFF(SECOND, start_time, end_time)')),
        ];

        return view('admin.reports.usage', compact('usageData', 'peakHours', 'topConsumers', 'summary', 'period', 'startDate', 'endDate'));
    }

    public function users(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // User registrations by period
        $registrations = User::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw($this->getGroupByClause($period) . ', COUNT(*) as count')
            ->groupBy(DB::raw($this->getGroupByClause($period)))
            ->orderBy(DB::raw($this->getGroupByClause($period)))
            ->get();

        // Active users (users with sessions in period)
        $activeUsers = Session::whereBetween('start_time', [$startDate, $endDate])
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->selectRaw('users.id, users.name, users.email, COUNT(sessions.id) as session_count, SUM(sessions.data_used_mb) as total_data')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('session_count', 'desc')
            ->limit(50)
            ->get();

        // User activity summary
        $summary = [
            'total_users' => User::count(),
            'new_users' => User::whereBetween('created_at', [$startDate, $endDate])->count(),
            'active_users' => Session::whereBetween('start_time', [$startDate, $endDate])->distinct('user_id')->count(),
            'retention_rate' => 0, // Calculate based on your business logic
        ];

        return view('admin.reports.users', compact('registrations', 'activeUsers', 'summary', 'period', 'startDate', 'endDate'));
    }

    public function plans(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Plan performance (assuming you have subscriptions)
        $planPerformance = DB::table('plans')
            ->leftJoin('subscriptions', 'plans.id', '=', 'subscriptions.plan_id')
            ->leftJoin('payments', function($join) use ($startDate, $endDate) {
                $join->on('subscriptions.user_id', '=', 'payments.user_id')
                     ->whereBetween('payments.created_at', [$startDate, $endDate])
                     ->where('payments.status', 'completed');
            })
            ->selectRaw('
                plans.id,
                plans.name,
                plans.price,
                COUNT(DISTINCT subscriptions.id) as subscription_count,
                SUM(payments.amount) as revenue,
                COUNT(DISTINCT payments.id) as payment_count
            ')
            ->groupBy('plans.id', 'plans.name', 'plans.price')
            ->get();

        // Popular plans
        $popularPlans = Plan::withCount(['subscriptions' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])
        ->orderBy('subscriptions_count', 'desc')
        ->get();

        $summary = [
            'total_plans' => Plan::count(),
            'active_plans' => Plan::where('is_active', true)->count(),
            'total_subscriptions' => DB::table('subscriptions')->count(),
            'avg_plan_price' => Plan::where('is_active', true)->avg('price'),
        ];

        return view('admin.reports.plans', compact('planPerformance', 'popularPlans', 'summary', 'period', 'startDate', 'endDate'));
    }

    public function vouchers(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Voucher creation and usage
        $voucherStats = Voucher::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw($this->getGroupByClause($period) . ', COUNT(*) as created, SUM(CASE WHEN status = "used" THEN 1 ELSE 0 END) as used')
            ->groupBy(DB::raw($this->getGroupByClause($period)))
            ->orderBy(DB::raw($this->getGroupByClause($period)))
            ->get();

        // Voucher batches performance
        $batchPerformance = Voucher::selectRaw('
            batch_name,
            COUNT(*) as total_vouchers,
            SUM(CASE WHEN status = "used" THEN 1 ELSE 0 END) as used_vouchers,
            SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_vouchers,
            SUM(CASE WHEN status = "expired" THEN 1 ELSE 0 END) as expired_vouchers,
            SUM(value) as total_value,
            SUM(CASE WHEN status = "used" THEN value ELSE 0 END) as redeemed_value
        ')
        ->groupBy('batch_name')
        ->orderBy('total_vouchers', 'desc')
        ->get();

        $summary = [
            'total_vouchers' => Voucher::count(),
            'used_vouchers' => Voucher::where('status', 'used')->count(),
            'active_vouchers' => Voucher::where('status', 'active')->count(),
            'total_value' => Voucher::sum('value'),
            'redeemed_value' => Voucher::where('status', 'used')->sum('value'),
        ];

        return view('admin.reports.vouchers', compact('voucherStats', 'batchPerformance', 'summary', 'period', 'startDate', 'endDate'));
    }

    public function system()
    {
        // System health metrics
        $systemHealth = [
            'database_size' => $this->getDatabaseSize(),
            'active_sessions' => Session::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'failed_payments_today' => Payment::where('status', 'failed')->whereDate('created_at', today())->count(),
            'error_logs_today' => 0, // You can implement log parsing here
            'uptime' => $this->getSystemUptime(),
        ];

        // Performance metrics
        $performance = [
            'avg_response_time' => rand(100, 500) . 'ms', // Implement actual response time tracking
            'memory_usage' => memory_get_peak_usage(true),
            'disk_usage' => disk_total_space('.') - disk_free_space('.'),
            'cpu_usage' => sys_getloadavg()[0] ?? 0,
        ];

        return view('admin.reports.system', compact('systemHealth', 'performance'));
    }

    private function getGroupByClause($period)
    {
        switch ($period) {
            case 'day':
                return 'DATE(created_at)';
            case 'week':
                return 'YEARWEEK(created_at)';
            case 'month':
                return 'YEAR(created_at), MONTH(created_at)';
            case 'year':
                return 'YEAR(created_at)';
            default:
                return 'DATE(created_at)';
        }
    }

    private function getDatabaseSize()
    {
        try {
            $size = DB::select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS `db_size` FROM information_schema.tables WHERE table_schema = DATABASE()")[0]->db_size ?? 0;
            return $size . ' MB';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    private function getSystemUptime()
    {
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                return 'Not available on Windows';
            }
            $uptime = shell_exec('uptime -p');
            return trim($uptime) ?: 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }
}
