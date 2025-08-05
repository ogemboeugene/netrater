<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Session;
use App\Models\Payment;
use App\Models\Router;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReportGenerationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 1800; // 30 minutes
    public int $tries = 2;

    protected string $reportType;
    protected array $parameters;
    protected ?int $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $reportType, array $parameters = [], ?int $userId = null)
    {
        $this->reportType = $reportType;
        $this->parameters = $parameters;
        $this->userId = $userId;
    }

    /**
     * Execute the report generation job.
     */
    public function handle(): void
    {
        Log::info("ReportGenerationJob: Generating {$this->reportType} report", $this->parameters);

        try {
            $reportData = $this->generateReportData();
            $filename = $this->saveReport($reportData);
            
            Log::info("ReportGenerationJob: Report generated successfully", [
                'type' => $this->reportType,
                'filename' => $filename,
                'user_id' => $this->userId,
            ]);

            // Notify user if specified
            if ($this->userId) {
                $this->notifyUser($filename);
            }

        } catch (\Exception $e) {
            Log::error("ReportGenerationJob: Failed to generate {$this->reportType} report", [
                'error' => $e->getMessage(),
                'parameters' => $this->parameters,
            ]);
            throw $e;
        }
    }

    /**
     * Generate report data based on type.
     */
    private function generateReportData(): array
    {
        $startDate = $this->parameters['start_date'] ?? Carbon::now()->subMonth()->startOfMonth();
        $endDate = $this->parameters['end_date'] ?? Carbon::now()->endOfMonth();

        switch ($this->reportType) {
            case 'revenue':
                return $this->generateRevenueReport($startDate, $endDate);
            case 'usage':
                return $this->generateUsageReport($startDate, $endDate);
            case 'user_activity':
                return $this->generateUserActivityReport($startDate, $endDate);
            case 'router_performance':
                return $this->generateRouterPerformanceReport($startDate, $endDate);
            case 'daily_summary':
                return $this->generateDailySummaryReport($startDate, $endDate);
            default:
                throw new \InvalidArgumentException("Unknown report type: {$this->reportType}");
        }
    }

    /**
     * Generate revenue report.
     */
    private function generateRevenueReport(string $startDate, string $endDate): array
    {
        $payments = Payment::with(['user', 'plan'])
            ->where('status', 'completed')
            ->whereBetween('processed_at', [$startDate, $endDate])
            ->get();

        $totalRevenue = $payments->sum('amount');
        $paymentsByGateway = $payments->groupBy('gateway')
            ->map(fn($group) => [
                'count' => $group->count(),
                'total' => $group->sum('amount'),
            ]);

        $dailyRevenue = $payments->groupBy(fn($payment) => 
            Carbon::parse($payment->processed_at)->format('Y-m-d')
        )->map(fn($group) => $group->sum('amount'));

        return [
            'period' => ['start' => $startDate, 'end' => $endDate],
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_transactions' => $payments->count(),
                'average_transaction' => $payments->count() > 0 ? $totalRevenue / $payments->count() : 0,
            ],
            'by_gateway' => $paymentsByGateway,
            'daily_revenue' => $dailyRevenue,
            'transactions' => $payments->map(fn($payment) => [
                'date' => $payment->processed_at,
                'user' => $payment->user->name,
                'email' => $payment->user->email,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'gateway' => $payment->gateway,
                'plan' => $payment->plan->name ?? 'N/A',
            ])->toArray(),
        ];
    }

    /**
     * Generate usage report.
     */
    private function generateUsageReport(string $startDate, string $endDate): array
    {
        $sessions = Session::with(['user', 'plan', 'router'])
            ->whereBetween('started_at', [$startDate, $endDate])
            ->get();

        $totalDataUsed = $sessions->sum('data_used_mb');
        $totalSessionTime = $sessions->sum('duration_minutes');
        $uniqueUsers = $sessions->pluck('user_id')->unique()->count();

        $usageByPlan = $sessions->groupBy('plan.name')
            ->map(fn($group) => [
                'sessions' => $group->count(),
                'data_used_mb' => $group->sum('data_used_mb'),
                'total_minutes' => $group->sum('duration_minutes'),
            ]);

        return [
            'period' => ['start' => $startDate, 'end' => $endDate],
            'summary' => [
                'total_sessions' => $sessions->count(),
                'unique_users' => $uniqueUsers,
                'total_data_used_gb' => round($totalDataUsed / 1024, 2),
                'total_session_hours' => round($totalSessionTime / 60, 2),
                'average_session_duration' => $sessions->count() > 0 ? round($totalSessionTime / $sessions->count(), 2) : 0,
            ],
            'by_plan' => $usageByPlan,
            'top_users' => $sessions->groupBy('user_id')
                ->map(fn($group) => [
                    'user' => $group->first()->user->name,
                    'email' => $group->first()->user->email,
                    'sessions' => $group->count(),
                    'data_used_mb' => $group->sum('data_used_mb'),
                    'total_minutes' => $group->sum('duration_minutes'),
                ])
                ->sortByDesc('data_used_mb')
                ->take(10)
                ->values()
                ->toArray(),
        ];
    }

    /**
     * Generate user activity report.
     */
    private function generateUserActivityReport(string $startDate, string $endDate): array
    {
        $newUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();
        $activeUsers = Session::whereBetween('started_at', [$startDate, $endDate])
            ->distinct('user_id')
            ->count('user_id');

        $userSessions = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->whereBetween('sessions.started_at', [$startDate, $endDate])
            ->select('users.name', 'users.email', 
                DB::raw('COUNT(*) as session_count'),
                DB::raw('SUM(duration_minutes) as total_minutes'),
                DB::raw('SUM(data_used_mb) as total_data_mb')
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('session_count')
            ->get();

        return [
            'period' => ['start' => $startDate, 'end' => $endDate],
            'summary' => [
                'new_users' => $newUsers,
                'active_users' => $activeUsers,
                'total_users' => User::count(),
            ],
            'user_details' => $userSessions->toArray(),
        ];
    }

    /**
     * Generate router performance report.
     */
    private function generateRouterPerformanceReport(string $startDate, string $endDate): array
    {
        $routers = Router::with(['sessions' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('started_at', [$startDate, $endDate]);
        }])->get();

        $routerStats = $routers->map(function ($router) {
            $sessions = $router->sessions;
            return [
                'name' => $router->name,
                'location' => $router->location,
                'type' => $router->type,
                'status' => $router->is_active ? 'Active' : 'Inactive',
                'sessions' => $sessions->count(),
                'data_served_gb' => round($sessions->sum('data_used_mb') / 1024, 2),
                'uptime_hours' => $this->calculateRouterUptime($router, $startDate, $endDate),
                'last_seen' => $router->last_seen_at,
            ];
        });

        return [
            'period' => ['start' => $startDate, 'end' => $endDate],
            'routers' => $routerStats->toArray(),
            'summary' => [
                'total_routers' => $routers->count(),
                'active_routers' => $routers->where('is_active', true)->count(),
                'total_sessions_served' => $routerStats->sum('sessions'),
                'total_data_served_gb' => $routerStats->sum('data_served_gb'),
            ],
        ];
    }

    /**
     * Generate daily summary report.
     */
    private function generateDailySummaryReport(string $startDate, string $endDate): array
    {
        $dailyStats = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $dayStart = $current->copy()->startOfDay();
            $dayEnd = $current->copy()->endOfDay();

            $dailyStats[] = [
                'date' => $current->format('Y-m-d'),
                'new_users' => User::whereBetween('created_at', [$dayStart, $dayEnd])->count(),
                'sessions' => Session::whereBetween('started_at', [$dayStart, $dayEnd])->count(),
                'revenue' => Payment::where('status', 'completed')
                    ->whereBetween('processed_at', [$dayStart, $dayEnd])
                    ->sum('amount'),
                'data_used_gb' => round(
                    Session::whereBetween('started_at', [$dayStart, $dayEnd])->sum('data_used_mb') / 1024,
                    2
                ),
            ];

            $current->addDay();
        }

        return [
            'period' => ['start' => $startDate, 'end' => $endDate],
            'daily_stats' => $dailyStats,
        ];
    }

    /**
     * Calculate router uptime (placeholder implementation).
     */
    private function calculateRouterUptime(Router $router, string $startDate, string $endDate): float
    {
        // This is a simplified calculation
        // In production, you'd track router ping/health check logs
        $totalHours = Carbon::parse($startDate)->diffInHours(Carbon::parse($endDate));
        return $router->is_active ? $totalHours * 0.99 : $totalHours * 0.85; // Assume 99% uptime for active routers
    }

    /**
     * Save report to storage.
     */
    private function saveReport(array $data): string
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "reports/{$this->reportType}_{$timestamp}.json";
        
        Storage::disk('local')->put($filename, json_encode($data, JSON_PRETTY_PRINT));
        
        return $filename;
    }

    /**
     * Notify user about completed report.
     */
    private function notifyUser(string $filename): void
    {
        if ($this->userId) {
            $user = User::find($this->userId);
            if ($user) {
                // Dispatch notification job
                NotificationJob::dispatch('report_ready', [
                    'user_id' => $this->userId,
                    'report_type' => $this->reportType,
                    'filename' => $filename,
                ])->onQueue('low');
            }
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("ReportGenerationJob: {$this->reportType} report generation failed", [
            'error' => $exception->getMessage(),
            'parameters' => $this->parameters,
            'user_id' => $this->userId,
        ]);
    }
}
