<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Plan;
use App\Models\Router;
use App\Models\User;
use App\Services\SessionService;
use App\Services\RouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

/**
 * Session Controller for NetRator WiFi Billing System
 * 
 * Handles WiFi session management including starting, stopping,
 * monitoring, and managing user internet sessions.
 */
class SessionController extends Controller
{
    private SessionService $sessionService;
    private RouterService $routerService;

    public function __construct(SessionService $sessionService, RouterService $routerService)
    {
        $this->sessionService = $sessionService;
        $this->routerService = $routerService;
    }

    /**
     * Start a new session
     */
    public function start(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'router_id' => 'nullable|exists:routers,id',
            'mac_address' => 'required|mac_address',
            'device_name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        $user = Auth::user();
        $plan = Plan::findOrFail($request->plan_id);

        // Check if plan is active
        if (!$plan->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Selected plan is not available',
            ], 400);
        }

        // Check if user has active subscription for this plan
        $activeSubscription = $user->subscriptions()
            ->where('plan_id', $plan->id)
            ->active()
            ->first();

        if (!$activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found for this plan',
            ], 400);
        }

        // Check simultaneous session limit
        $activeSessions = $user->activeSessions()->count();
        $sessionLimit = $plan->simultaneous_sessions ?? 1;
        
        if ($activeSessions >= $sessionLimit) {
            return response()->json([
                'success' => false,
                'message' => "Maximum number of simultaneous sessions ({$sessionLimit}) reached",
            ], 400);
        }

        try {
            // Auto-select router if not provided
            $routerId = $request->router_id;
            if (!$routerId) {
                $router = $this->routerService->selectOptimalRouter();
                if (!$router) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No available routers found',
                    ], 503);
                }
                $routerId = $router->id;
            }

            $session = $this->sessionService->startSession([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'router_id' => $routerId,
                'mac_address' => $request->mac_address,
                'device_name' => $request->device_name,
                'subscription_id' => $activeSubscription->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Session started successfully',
                'data' => [
                    'session_id' => $session->id,
                    'started_at' => $session->started_at,
                    'expires_at' => $session->expires_at,
                    'plan' => [
                        'name' => $plan->name,
                        'type' => $plan->type,
                        'data_limit_mb' => $plan->data_limit_mb,
                        'speed_limit_download_kbps' => $plan->speed_limit_download_kbps,
                        'speed_limit_upload_kbps' => $plan->speed_limit_upload_kbps,
                    ],
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to start session', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to start session. Please try again.',
            ], 500);
        }
    }

    /**
     * Stop a session
     */
    public function stop(Request $request, Session $session)
    {
        $user = Auth::user();

        // Check if user owns the session
        if ($session->user_id !== $user->id && !$user->hasRole(['admin', 'operator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $this->sessionService->stopSession($session);

            return response()->json([
                'success' => true,
                'message' => 'Session stopped successfully',
                'data' => [
                    'session_id' => $session->id,
                    'stopped_at' => $session->stopped_at,
                    'duration_minutes' => $session->duration_minutes,
                    'data_used_mb' => $session->data_used_mb,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to stop session', [
                'session_id' => $session->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to stop session. Please try again.',
            ], 500);
        }
    }

    /**
     * Get session status
     */
    public function status(Session $session)
    {
        $user = Auth::user();

        // Check if user owns the session or is admin
        if ($session->user_id !== $user->id && !$user->hasRole(['admin', 'operator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $sessionData = [
            'id' => $session->id,
            'status' => $session->status,
            'started_at' => $session->started_at,
            'expires_at' => $session->expires_at,
            'stopped_at' => $session->stopped_at,
            'duration_minutes' => $session->duration_minutes,
            'data_used_mb' => $session->data_used_mb,
            'plan' => [
                'name' => $session->plan->name,
                'type' => $session->plan->type,
                'data_limit_mb' => $session->plan->data_limit_mb,
            ],
            'router' => [
                'name' => $session->router->name,
                'location' => $session->router->location,
            ],
        ];

        // Add real-time data for active sessions
        if ($session->isActive()) {
            try {
                $liveData = $this->sessionService->getLiveSessionData($session);
                $sessionData = array_merge($sessionData, $liveData);
            } catch (\Exception $e) {
                Log::warning('Failed to get live session data', [
                    'session_id' => $session->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $sessionData,
        ]);
    }

    /**
     * Get user's active sessions
     */
    public function activeSessions()
    {
        $user = Auth::user();
        
        $sessions = $user->activeSessions()
            ->with(['plan', 'router'])
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'started_at' => $session->started_at,
                    'expires_at' => $session->expires_at,
                    'duration_minutes' => $session->duration_minutes,
                    'data_used_mb' => $session->data_used_mb,
                    'plan' => [
                        'name' => $session->plan->name,
                        'type' => $session->plan->type,
                    ],
                    'router' => [
                        'name' => $session->router->name,
                        'location' => $session->router->location,
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $sessions,
        ]);
    }

    /**
     * Get session history
     */
    public function history(Request $request)
    {
        $user = Auth::user();

        $query = $user->sessions()->with(['plan', 'router']);

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('started_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('started_at', '<=', $request->end_date);
        }

        // Filter by plan
        if ($request->has('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $sessions = $query->orderBy('started_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $sessions->map(function ($session) {
                return [
                    'id' => $session->id,
                    'status' => $session->status,
                    'started_at' => $session->started_at,
                    'stopped_at' => $session->stopped_at,
                    'duration_minutes' => $session->duration_minutes,
                    'data_used_mb' => $session->data_used_mb,
                    'plan' => [
                        'name' => $session->plan->name,
                        'type' => $session->plan->type,
                    ],
                    'router' => [
                        'name' => $session->router->name,
                        'location' => $session->router->location,
                    ],
                ];
            }),
            'pagination' => [
                'current_page' => $sessions->currentPage(),
                'total_pages' => $sessions->lastPage(),
                'total_items' => $sessions->total(),
                'per_page' => $sessions->perPage(),
            ],
        ]);
    }

    /**
     * Admin: Get all sessions
     */
    public function adminIndex(Request $request)
    {
        $this->authorize('manage-sessions');

        $query = Session::with(['user', 'plan', 'router']);

        // Search by user
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by plan
        if ($request->has('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by router
        if ($request->has('router_id')) {
            $query->where('router_id', $request->router_id);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('started_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('started_at', '<=', $request->end_date);
        }

        $sessions = $query->orderBy('started_at', 'desc')->paginate(50);

        return view('admin.sessions.index', compact('sessions'));
    }

    /**
     * Admin: Show session details
     */
    public function adminShow(Session $session)
    {
        $this->authorize('manage-sessions');

        $session->load(['user', 'plan', 'router', 'subscription']);

        return view('admin.sessions.show', compact('session'));
    }

    /**
     * Admin: Force stop session
     */
    public function adminStop(Session $session)
    {
        $this->authorize('manage-sessions');

        try {
            $this->sessionService->stopSession($session, 'force_stopped');

            return redirect()->back()
                ->with('success', 'Session stopped successfully');

        } catch (\Exception $e) {
            Log::error('Admin failed to stop session', [
                'session_id' => $session->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to stop session');
        }
    }

    /**
     * Admin: Bulk session actions
     */
    public function adminBulkAction(Request $request)
    {
        $this->authorize('manage-sessions');

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:stop,delete',
            'session_ids' => 'required|array|min:1',
            'session_ids.*' => 'exists:sessions,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $sessionIds = $request->session_ids;
        $action = $request->action;

        try {
            switch ($action) {
                case 'stop':
                    $sessions = Session::whereIn('id', $sessionIds)
                        ->where('status', Session::STATUS_ACTIVE)
                        ->get();
                    
                    foreach ($sessions as $session) {
                        $this->sessionService->stopSession($session, 'bulk_stopped');
                    }
                    
                    $message = 'Sessions stopped successfully';
                    break;

                case 'delete':
                    // Only allow deletion of stopped sessions
                    Session::whereIn('id', $sessionIds)
                        ->where('status', '!=', Session::STATUS_ACTIVE)
                        ->delete();
                    
                    $message = 'Sessions deleted successfully';
                    break;
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Bulk session action failed', [
                'action' => $action,
                'session_ids' => $sessionIds,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Bulk action failed');
        }
    }

    /**
     * Get session analytics
     */
    public function analytics(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'operator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $period = $request->get('period', 'week');
        [$startDate, $endDate] = $this->getPeriodDates($period);

        $analytics = [
            'total_sessions' => Session::whereBetween('started_at', [$startDate, $endDate])->count(),
            'active_sessions' => Session::active()->count(),
            'avg_duration' => Session::whereBetween('started_at', [$startDate, $endDate])
                ->avg('duration_minutes'),
            'total_data_usage' => Session::whereBetween('started_at', [$startDate, $endDate])
                ->sum('data_used_mb'),
            'popular_plans' => $this->getPopularPlans($startDate, $endDate),
            'busy_routers' => $this->getBusyRouters($startDate, $endDate),
            'hourly_distribution' => $this->getHourlySessionDistribution($startDate, $endDate),
        ];

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }

    /**
     * Helper methods
     */
    private function getPeriodDates(string $period): array
    {
        return match ($period) {
            'today' => [today(), today()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfWeek(), now()->endOfWeek()],
        };
    }

    private function getPopularPlans($startDate, $endDate): array
    {
        return Session::whereBetween('started_at', [$startDate, $endDate])
            ->join('plans', 'sessions.plan_id', '=', 'plans.id')
            ->selectRaw('plans.name, COUNT(*) as session_count')
            ->groupBy('plans.id', 'plans.name')
            ->orderBy('session_count', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    private function getBusyRouters($startDate, $endDate): array
    {
        return Session::whereBetween('started_at', [$startDate, $endDate])
            ->join('routers', 'sessions.router_id', '=', 'routers.id')
            ->selectRaw('routers.name, routers.location, COUNT(*) as session_count')
            ->groupBy('routers.id', 'routers.name', 'routers.location')
            ->orderBy('session_count', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    private function getHourlySessionDistribution($startDate, $endDate): array
    {
        return Session::whereBetween('started_at', [$startDate, $endDate])
            ->selectRaw('EXTRACT(hour from started_at) as hour, COUNT(*) as session_count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('session_count', 'hour')
            ->toArray();
    }
}
