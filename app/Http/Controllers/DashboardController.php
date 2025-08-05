<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Payment;
use App\Models\User;
use App\Models\Plan;
use App\Models\Router;
use App\Models\Voucher;
use App\Services\SessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * Dashboard Controller for NetRator WiFi Billing System
 * 
 * Provides dashboard functionality for admin and user views
 * with real-time analytics and system monitoring.
 */
class DashboardController extends Controller
{
    private SessionService $sessionService;

    public function __construct(SessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    /**
     * Show admin dashboard
     */
    public function adminDashboard(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'operator'])) {
            return redirect()->route('user.dashboard');
        }

        $period = $request->get('period', 'today');
        [$startDate, $endDate] = $this->getPeriodDates($period);

        // Get key metrics
        $metrics = $this->getAdminMetrics($startDate, $endDate);
        
        // Get charts data
        $chartsData = $this->getChartsData($startDate, $endDate);
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();

        return view('admin.dashboard', compact(
            'metrics',
            'chartsData',
            'recentActivities',
            'period'
        ));
    }

    /**
     * Show user dashboard
     */
    public function userDashboard()
    {
        $user = Auth::user();
        
        // Get user's active sessions
        $activeSessions = $user->activeSessions()->with(['plan', 'router'])->get();
        
        // Get user's recent sessions
        $recentSessions = $user->sessions()
            ->with(['plan', 'router'])
            ->orderBy('started_at', 'desc')
            ->limit(10)
            ->get();
        
        // Get user's payment history
        $recentPayments = $user->payments()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get usage statistics
        $usageStats = $this->getUserUsageStats($user);
        
        // Get available plans
        $availablePlans = Plan::active()->get();

        return view('user.dashboard', compact(
            'activeSessions',
            'recentSessions',
            'recentPayments',
            'usageStats',
            'availablePlans'
        ));
    }

    /**
     * Get admin metrics
     */
    private function getAdminMetrics(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'revenue' => [
                'total' => Payment::successful()
                    ->whereBetween('processed_at', [$startDate, $endDate])
                    ->sum('amount'),
                'today' => Payment::successful()
                    ->whereDate('processed_at', today())
                    ->sum('amount'),
                'growth' => $this->calculateRevenueGrowth($startDate, $endDate),
            ],
            'users' => [
                'total' => User::count(),
                'active' => User::where('status', User::STATUS_ACTIVE)->count(),
                'new_today' => User::whereDate('created_at', today())->count(),
                'growth' => $this->calculateUserGrowth(),
            ],
            'sessions' => [
                'active' => Session::active()->count(),
                'total_today' => Session::whereDate('started_at', today())->count(),
                'total_period' => Session::whereBetween('started_at', [$startDate, $endDate])->count(),
                'avg_duration' => $this->getAverageSessionDuration($startDate, $endDate),
            ],
            'routers' => [
                'total' => Router::count(),
                'online' => Router::active()
                    ->where('last_seen_at', '>', now()->subMinutes(5))
                    ->count(),
                'utilization' => $this->getRouterUtilization(),
            ],
            'data_usage' => [
                'total_mb' => Session::whereBetween('started_at', [$startDate, $endDate])
                    ->sum('data_used_mb'),
                'avg_per_session' => Session::whereBetween('started_at', [$startDate, $endDate])
                    ->avg('data_used_mb'),
            ],
        ];
    }

    /**
     * Get charts data
     */
    private function getChartsData(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'revenue_chart' => $this->getRevenueChartData($startDate, $endDate),
            'sessions_chart' => $this->getSessionsChartData($startDate, $endDate),
            'usage_chart' => $this->getUsageChartData($startDate, $endDate),
            'plans_chart' => $this->getPlansChartData($startDate, $endDate),
        ];
    }

    /**
     * Get revenue chart data
     */
    private function getRevenueChartData(Carbon $startDate, Carbon $endDate): array
    {
        $payments = Payment::successful()
            ->whereBetween('processed_at', [$startDate, $endDate])
            ->selectRaw('DATE(processed_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $payments->pluck('date')->map(function ($date) {
                return Carbon::parse($date)->format('M j');
            })->toArray(),
            'data' => $payments->pluck('total')->toArray(),
        ];
    }

    /**
     * Get sessions chart data
     */
    private function getSessionsChartData(Carbon $startDate, Carbon $endDate): array
    {
        $sessions = Session::whereBetween('started_at', [$startDate, $endDate])
            ->selectRaw('DATE(started_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $sessions->pluck('date')->map(function ($date) {
                return Carbon::parse($date)->format('M j');
            })->toArray(),
            'data' => $sessions->pluck('total')->toArray(),
        ];
    }

    /**
     * Get usage chart data
     */
    private function getUsageChartData(Carbon $startDate, Carbon $endDate): array
    {
        $usage = Session::whereBetween('started_at', [$startDate, $endDate])
            ->selectRaw('DATE(started_at) as date, SUM(data_used_mb) as total_mb')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $usage->pluck('date')->map(function ($date) {
                return Carbon::parse($date)->format('M j');
            })->toArray(),
            'data' => $usage->pluck('total_mb')->map(function ($mb) {
                return round($mb / 1024, 2); // Convert to GB
            })->toArray(),
        ];
    }

    /**
     * Get plans chart data
     */
    private function getPlansChartData(Carbon $startDate, Carbon $endDate): array
    {
        $planUsage = Session::whereBetween('started_at', [$startDate, $endDate])
            ->join('plans', 'sessions.plan_id', '=', 'plans.id')
            ->selectRaw('plans.name, COUNT(*) as usage_count')
            ->groupBy('plans.id', 'plans.name')
            ->orderBy('usage_count', 'desc')
            ->limit(10)
            ->get();

        return [
            'labels' => $planUsage->pluck('name')->toArray(),
            'data' => $planUsage->pluck('usage_count')->toArray(),
        ];
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent user registrations
        $newUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'user_registered',
                    'message' => "New user registered: {$user->name}",
                    'timestamp' => $user->created_at,
                    'icon' => 'user-plus',
                    'color' => 'green',
                ];
            });

        // Recent payments
        $recentPayments = Payment::successful()
            ->with('user')
            ->orderBy('processed_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => 'payment_completed',
                    'message' => "Payment completed: {$payment->formatted_amount} by {$payment->user->name}",
                    'timestamp' => $payment->processed_at,
                    'icon' => 'credit-card',
                    'color' => 'blue',
                ];
            });

        // Recent sessions
        $recentSessions = Session::active()
            ->with('user')
            ->orderBy('started_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($session) {
                return [
                    'type' => 'session_started',
                    'message' => "Session started by {$session->user->name}",
                    'timestamp' => $session->started_at,
                    'icon' => 'wifi',
                    'color' => 'green',
                ];
            });

        $activities = collect()
            ->merge($newUsers)
            ->merge($recentPayments)
            ->merge($recentSessions)
            ->sortByDesc('timestamp')
            ->take(15)
            ->values()
            ->toArray();

        return $activities;
    }

    /**
     * Get user usage statistics
     */
    private function getUserUsageStats(User $user): array
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        return [
            'this_month' => [
                'sessions' => $user->sessions()
                    ->where('started_at', '>=', $thisMonth)
                    ->count(),
                'duration_minutes' => $user->sessions()
                    ->where('started_at', '>=', $thisMonth)
                    ->sum('duration_minutes'),
                'data_used_mb' => $user->sessions()
                    ->where('started_at', '>=', $thisMonth)
                    ->sum('data_used_mb'),
                'spending' => $user->payments()
                    ->successful()
                    ->where('processed_at', '>=', $thisMonth)
                    ->sum('amount'),
            ],
            'last_month' => [
                'sessions' => $user->sessions()
                    ->whereBetween('started_at', [$lastMonth, $thisMonth])
                    ->count(),
                'duration_minutes' => $user->sessions()
                    ->whereBetween('started_at', [$lastMonth, $thisMonth])
                    ->sum('duration_minutes'),
                'data_used_mb' => $user->sessions()
                    ->whereBetween('started_at', [$lastMonth, $thisMonth])
                    ->sum('data_used_mb'),
                'spending' => $user->payments()
                    ->successful()
                    ->whereBetween('processed_at', [$lastMonth, $thisMonth])
                    ->sum('amount'),
            ],
        ];
    }

    /**
     * Get period dates
     */
    private function getPeriodDates(string $period): array
    {
        return match ($period) {
            'today' => [today(), today()->endOfDay()],
            'yesterday' => [yesterday(), yesterday()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [today(), today()->endOfDay()],
        };
    }

    /**
     * Calculate revenue growth
     */
    private function calculateRevenueGrowth(Carbon $startDate, Carbon $endDate): float
    {
        $currentPeriod = Payment::successful()
            ->whereBetween('processed_at', [$startDate, $endDate])
            ->sum('amount');

        $periodLength = $startDate->diffInDays($endDate);
        $previousStart = $startDate->copy()->subDays($periodLength);
        $previousEnd = $endDate->copy()->subDays($periodLength);

        $previousPeriod = Payment::successful()
            ->whereBetween('processed_at', [$previousStart, $previousEnd])
            ->sum('amount');

        if ($previousPeriod == 0) {
            return $currentPeriod > 0 ? 100 : 0;
        }

        return round((($currentPeriod - $previousPeriod) / $previousPeriod) * 100, 2);
    }

    /**
     * Calculate user growth
     */
    private function calculateUserGrowth(): float
    {
        $thisMonth = User::whereMonth('created_at', now()->month)->count();
        $lastMonth = User::whereMonth('created_at', now()->subMonth()->month)->count();

        if ($lastMonth == 0) {
            return $thisMonth > 0 ? 100 : 0;
        }

        return round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2);
    }

    /**
     * Get average session duration
     */
    private function getAverageSessionDuration(Carbon $startDate, Carbon $endDate): int
    {
        return (int) Session::whereBetween('started_at', [$startDate, $endDate])
            ->avg('duration_minutes');
    }

    /**
     * Get router utilization
     */
    private function getRouterUtilization(): float
    {
        $routers = Router::active()->get();
        $totalCapacity = $routers->sum(function ($router) {
            return $router->configuration['max_concurrent_users'] ?? 100;
        });

        $activeUsers = Session::active()->count();

        return $totalCapacity > 0 ? round(($activeUsers / $totalCapacity) * 100, 2) : 0;
    }

    /**
     * Get dashboard API data
     */
    public function getDashboardData(Request $request)
    {
        $user = Auth::user();
        
        if ($user->hasRole(['admin', 'operator'])) {
            $period = $request->get('period', 'today');
            [$startDate, $endDate] = $this->getPeriodDates($period);
            
            return response()->json([
                'metrics' => $this->getAdminMetrics($startDate, $endDate),
                'charts' => $this->getChartsData($startDate, $endDate),
            ]);
        } else {
            return response()->json([
                'usage_stats' => $this->getUserUsageStats($user),
                'active_sessions' => $user->activeSessions()->count(),
            ]);
        }
    }
}
