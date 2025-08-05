<?php

namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\Session;
use App\Services\RouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;

/**
 * Router Controller for NetRator WiFi Billing System
 * 
 * Handles router management, configuration, monitoring,
 * and integration with MikroTik and Ubiquiti devices.
 */
class RouterController extends Controller
{
    private RouterService $routerService;

    public function __construct(RouterService $routerService)
    {
        $this->routerService = $routerService;
    }

    /**
     * Admin: List all routers
     */
    public function index(Request $request)
    {
        $this->authorize('manage-routers');

        $query = Router::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by location
        if ($request->has('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        $routers = $query->orderBy('created_at', 'desc')->paginate(20);

        // Add real-time status for each router
        foreach ($routers as $router) {
            $router->realtime_status = $this->routerService->getRouterStatus($router);
        }

        return view('admin.routers.index', compact('routers'));
    }

    /**
     * Admin: Show create router form
     */
    public function create()
    {
        $this->authorize('manage-routers');

        return view('admin.routers.create');
    }

    /**
     * Admin: Store new router
     */
    public function store(Request $request)
    {
        $this->authorize('manage-routers');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:mikrotik,ubiquiti,other',
            'ip_address' => 'required|ip|unique:routers',
            'api_port' => 'required|integer|min:1|max:65535',
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'configuration' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Test connection before saving
            $testResult = $this->routerService->testRouterConnection([
                'type' => $request->type,
                'ip_address' => $request->ip_address,
                'api_port' => $request->api_port,
                'username' => $request->username,
                'password' => $request->password,
            ]);

            if (!$testResult['success']) {
                return redirect()->back()
                    ->withErrors(['connection' => 'Failed to connect to router: ' . $testResult['message']])
                    ->withInput();
            }

            $routerData = $validator->validated();
            $routerData['password'] = Crypt::encryptString($routerData['password']);
            $routerData['created_by'] = Auth::id();

            // Set default configuration based on router type
            if (empty($routerData['configuration'])) {
                $routerData['configuration'] = $this->getDefaultConfiguration($request->type);
            }

            $router = Router::create($routerData);

            // Initialize router configuration
            $this->routerService->initializeRouter($router);

            return redirect()->route('admin.routers.show', $router)
                ->with('success', 'Router created and configured successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create router', [
                'ip_address' => $request->ip_address,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to create router. Please check your settings.'])
                ->withInput();
        }
    }

    /**
     * Admin: Show router details
     */
    public function show(Router $router)
    {
        $this->authorize('manage-routers');

        // Get router status and statistics
        $status = $this->routerService->getRouterStatus($router);
        $stats = $this->getRouterStats($router);
        
        // Get recent sessions
        $recentSessions = $router->sessions()
            ->with(['user', 'plan'])
            ->orderBy('started_at', 'desc')
            ->limit(10)
            ->get();

        // Get active sessions
        $activeSessions = $router->sessions()
            ->active()
            ->with(['user', 'plan'])
            ->get();

        return view('admin.routers.show', compact(
            'router',
            'status',
            'stats',
            'recentSessions',
            'activeSessions'
        ));
    }

    /**
     * Admin: Show edit router form
     */
    public function edit(Router $router)
    {
        $this->authorize('manage-routers');

        // Decrypt password for editing
        try {
            $router->password = Crypt::decryptString($router->password);
        } catch (\Exception $e) {
            $router->password = '';
        }

        return view('admin.routers.edit', compact('router'));
    }

    /**
     * Admin: Update router
     */
    public function update(Request $request, Router $router)
    {
        $this->authorize('manage-routers');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:mikrotik,ubiquiti,other',
            'ip_address' => 'required|ip|unique:routers,ip_address,' . $router->id,
            'api_port' => 'required|integer|min:1|max:65535',
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'configuration' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Test connection if credentials changed
            $credentialsChanged = (
                $router->ip_address !== $request->ip_address ||
                $router->api_port !== $request->api_port ||
                $router->username !== $request->username ||
                Crypt::decryptString($router->password) !== $request->password
            );

            if ($credentialsChanged) {
                $testResult = $this->routerService->testRouterConnection([
                    'type' => $request->type,
                    'ip_address' => $request->ip_address,
                    'api_port' => $request->api_port,
                    'username' => $request->username,
                    'password' => $request->password,
                ]);

                if (!$testResult['success']) {
                    return redirect()->back()
                        ->withErrors(['connection' => 'Failed to connect to router: ' . $testResult['message']])
                        ->withInput();
                }
            }

            $routerData = $validator->validated();
            $routerData['password'] = Crypt::encryptString($routerData['password']);
            $routerData['updated_by'] = Auth::id();

            $router->update($routerData);

            return redirect()->route('admin.routers.show', $router)
                ->with('success', 'Router updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update router', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update router. Please check your settings.'])
                ->withInput();
        }
    }

    /**
     * Admin: Delete router
     */
    public function destroy(Router $router)
    {
        $this->authorize('manage-routers');

        // Check if router has active sessions
        $activeSessions = $router->sessions()->active()->count();
        if ($activeSessions > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete router with active sessions.');
        }

        try {
            // Clean up router configuration
            $this->routerService->cleanupRouter($router);
            
            $router->delete();

            return redirect()->route('admin.routers.index')
                ->with('success', 'Router deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to delete router', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete router.');
        }
    }

    /**
     * Admin: Toggle router status
     */
    public function toggleStatus(Router $router)
    {
        $this->authorize('manage-routers');

        $router->update([
            'is_active' => !$router->is_active,
            'updated_by' => Auth::id(),
        ]);

        $status = $router->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Router {$status} successfully!");
    }

    /**
     * Admin: Test router connection
     */
    public function testConnection(Router $router)
    {
        $this->authorize('manage-routers');

        try {
            $result = $this->routerService->testRouterConnection([
                'type' => $router->type,
                'ip_address' => $router->ip_address,
                'api_port' => $router->api_port,
                'username' => $router->username,
                'password' => Crypt::decryptString($router->password),
            ]);

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Admin: Sync router users
     */
    public function syncUsers(Router $router)
    {
        $this->authorize('manage-routers');

        try {
            $result = $this->routerService->syncRouterUsers($router);

            return redirect()->back()
                ->with('success', "Synced {$result['synced']} users successfully!");

        } catch (\Exception $e) {
            Log::error('Failed to sync router users', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to sync users.');
        }
    }

    /**
     * Admin: Reboot router
     */
    public function reboot(Router $router)
    {
        $this->authorize('manage-routers');

        try {
            $result = $this->routerService->rebootRouter($router);

            if ($result['success']) {
                return redirect()->back()
                    ->with('success', 'Router reboot initiated successfully!');
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to reboot router: ' . $result['message']);
            }

        } catch (\Exception $e) {
            Log::error('Failed to reboot router', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reboot router.');
        }
    }

    /**
     * Admin: Get router logs
     */
    public function logs(Router $router, Request $request)
    {
        $this->authorize('manage-routers');

        try {
            $lines = $request->get('lines', 50);
            $logs = $this->routerService->getRouterLogs($router, $lines);

            return response()->json([
                'success' => true,
                'data' => $logs,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch logs: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Admin: Update router configuration
     */
    public function updateConfiguration(Request $request, Router $router)
    {
        $this->authorize('manage-routers');

        $validator = Validator::make($request->all(), [
            'configuration' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $router->update([
                'configuration' => $request->configuration,
                'updated_by' => Auth::id(),
            ]);

            // Apply configuration to router
            $this->routerService->applyConfiguration($router, $request->configuration);

            return response()->json([
                'success' => true,
                'message' => 'Configuration updated successfully!',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update router configuration', [
                'router_id' => $router->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update configuration.',
            ], 500);
        }
    }

    /**
     * Get router statistics
     */
    private function getRouterStats(Router $router): array
    {
        $thirtyDaysAgo = now()->subDays(30);

        return [
            'total_sessions' => $router->sessions()->count(),
            'active_sessions' => $router->sessions()->active()->count(),
            'sessions_today' => $router->sessions()
                ->whereDate('started_at', today())
                ->count(),
            'sessions_this_month' => $router->sessions()
                ->where('started_at', '>', $thirtyDaysAgo)
                ->count(),
            'avg_session_duration' => $router->sessions()->avg('duration_minutes'),
            'total_data_usage' => $router->sessions()->sum('data_used_mb'),
            'uptime_percentage' => $this->calculateUptimePercentage($router),
            'load_percentage' => $this->calculateLoadPercentage($router),
        ];
    }

    /**
     * Calculate router uptime percentage
     */
    private function calculateUptimePercentage(Router $router): float
    {
        // This would be calculated based on router status checks
        // For now, return a mock value
        return 99.5;
    }

    /**
     * Calculate router load percentage
     */
    private function calculateLoadPercentage(Router $router): float
    {
        $activeSessions = $router->sessions()->active()->count();
        $maxUsers = $router->configuration['max_concurrent_users'] ?? 100;
        
        return $maxUsers > 0 ? round(($activeSessions / $maxUsers) * 100, 2) : 0;
    }

    /**
     * Get default configuration for router type
     */
    private function getDefaultConfiguration(string $type): array
    {
        return match ($type) {
            'mikrotik' => [
                'max_concurrent_users' => 100,
                'session_timeout' => 3600,
                'idle_timeout' => 600,
                'hotspot_interface' => 'wlan1',
                'dns_servers' => ['8.8.8.8', '8.8.4.4'],
                'rate_limiting' => true,
                'monitoring_enabled' => true,
            ],
            'ubiquiti' => [
                'max_concurrent_users' => 100,
                'session_timeout' => 3600,
                'idle_timeout' => 600,
                'guest_network_enabled' => true,
                'bandwidth_profile' => 'default',
                'monitoring_enabled' => true,
            ],
            default => [
                'max_concurrent_users' => 50,
                'session_timeout' => 3600,
                'monitoring_enabled' => false,
            ],
        };
    }

    /**
     * API: Get router status for monitoring
     */
    public function apiStatus(Router $router)
    {
        try {
            $status = $this->routerService->getRouterStatus($router);
            
            return response()->json([
                'success' => true,
                'data' => $status,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get router status',
            ], 500);
        }
    }
}
