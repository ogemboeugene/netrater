<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Session;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

/**
 * User Management Controller for NetRator WiFi Billing System
 * 
 * Handles user management for admin users including CRUD operations,
 * role management, session control, and user analytics.
 */
class UserManagementController extends Controller
{
    /**
     * Admin: List all users
     */
    public function index(Request $request)
    {
        $this->authorize('manage-users');

        $query = User::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by role
        if ($request->has('role')) {
            $query->role($request->role);
        }

        // Filter by registration date
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by verification status
        if ($request->has('verified')) {
            if ($request->verified === 'email') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->verified === 'phone') {
                $query->whereNotNull('phone_verified_at');
            } elseif ($request->verified === 'unverified') {
                $query->whereNull('email_verified_at')
                      ->whereNull('phone_verified_at');
            }
        }

        $users = $query->with('roles')
            ->withCount(['sessions', 'payments', 'activeSessions'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        // Get summary statistics
        $stats = $this->getUserStats($request);

        // Get available roles
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'stats', 'roles'));
    }

    /**
     * Admin: Show create user form
     */
    public function create()
    {
        $this->authorize('manage-users');

        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Admin: Store new user
     */
    public function store(Request $request)
    {
        $this->authorize('manage-users');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users',
            'phone' => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,name',
            'email_verified' => 'boolean',
            'phone_verified' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $userData = $validator->validated();
            $userData['password'] = Hash::make($userData['password']);
            
            // Set verification timestamps
            if ($request->boolean('email_verified') && $userData['email']) {
                $userData['email_verified_at'] = now();
            }
            if ($request->boolean('phone_verified')) {
                $userData['phone_verified_at'] = now();
            }

            $user = User::create($userData);

            // Assign roles
            if ($request->has('roles')) {
                $user->assignRole($request->roles);
            }

            return redirect()->route('admin.users.show', $user)
                ->with('success', 'User created successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create user', [
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to create user.')
                ->withInput();
        }
    }

    /**
     * Admin: Show user details
     */
    public function show(User $user)
    {
        $this->authorize('manage-users');

        $user->load('roles');

        // Get user statistics
        $stats = $this->getUserDetailStats($user);

        // Get recent activities
        $recentSessions = $user->sessions()
            ->with(['plan', 'router'])
            ->orderBy('started_at', 'desc')
            ->limit(10)
            ->get();

        $recentPayments = $user->payments()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $activeSubscriptions = $user->subscriptions()
            ->active()
            ->with('plan')
            ->get();

        $activeSessions = $user->sessions()
            ->active()
            ->with(['plan', 'router'])
            ->get();

        return view('admin.users.show', compact(
            'user',
            'stats',
            'recentSessions',
            'recentPayments',
            'activeSubscriptions',
            'activeSessions'
        ));
    }

    /**
     * Admin: Show edit user form
     */
    public function edit(User $user)
    {
        $this->authorize('manage-users');

        $user->load('roles');
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Admin: Update user
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('manage-users');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|unique:users,phone,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,name',
            'email_verified' => 'boolean',
            'phone_verified' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $userData = $validator->validated();
            
            // Update password only if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($userData['password']);
            } else {
                unset($userData['password']);
            }

            // Handle verification status changes
            if ($request->boolean('email_verified') && $userData['email']) {
                $userData['email_verified_at'] = $user->email_verified_at ?: now();
            } else {
                $userData['email_verified_at'] = null;
            }

            if ($request->boolean('phone_verified')) {
                $userData['phone_verified_at'] = $user->phone_verified_at ?: now();
            } else {
                $userData['phone_verified_at'] = null;
            }

            $user->update($userData);

            // Sync roles
            if ($request->has('roles')) {
                $user->syncRoles($request->roles);
            } else {
                $user->syncRoles([]);
            }

            return redirect()->route('admin.users.show', $user)
                ->with('success', 'User updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update user', [
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update user.')
                ->withInput();
        }
    }

    /**
     * Admin: Delete user
     */
    public function destroy(User $user)
    {
        $this->authorize('manage-users');

        // Prevent deletion of admin users
        if ($user->hasRole('admin')) {
            return redirect()->back()
                ->with('error', 'Cannot delete admin users.');
        }

        // Check if user has active sessions
        $activeSessions = $user->sessions()->active()->count();
        if ($activeSessions > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete user with active sessions.');
        }

        try {
            // Soft delete user
            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to delete user', [
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete user.');
        }
    }

    /**
     * Admin: Toggle user status
     */
    public function toggleStatus(User $user)
    {
        $this->authorize('manage-users');

        // Prevent status change for admin users
        if ($user->hasRole('admin') && $user->status === User::STATUS_ACTIVE) {
            return redirect()->back()
                ->with('error', 'Cannot deactivate admin users.');
        }

        $newStatus = match ($user->status) {
            User::STATUS_ACTIVE => User::STATUS_INACTIVE,
            User::STATUS_INACTIVE => User::STATUS_ACTIVE,
            User::STATUS_SUSPENDED => User::STATUS_ACTIVE,
            default => User::STATUS_ACTIVE,
        };

        $user->update(['status' => $newStatus]);

        // Terminate active sessions if user is deactivated or suspended
        if ($newStatus !== User::STATUS_ACTIVE) {
            $this->terminateUserSessions($user);
        }

        $statusText = match ($newStatus) {
            User::STATUS_ACTIVE => 'activated',
            User::STATUS_INACTIVE => 'deactivated',
            User::STATUS_SUSPENDED => 'suspended',
        };

        return redirect()->back()
            ->with('success', "User {$statusText} successfully!");
    }

    /**
     * Admin: Suspend user
     */
    public function suspend(Request $request, User $user)
    {
        $this->authorize('manage-users');

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
            'duration' => 'nullable|integer|min:1',
            'duration_unit' => 'nullable|in:hours,days,weeks,months',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $suspendedUntil = null;
            if ($request->filled('duration') && $request->filled('duration_unit')) {
                $suspendedUntil = match ($request->duration_unit) {
                    'hours' => now()->addHours($request->duration),
                    'days' => now()->addDays($request->duration),
                    'weeks' => now()->addWeeks($request->duration),
                    'months' => now()->addMonths($request->duration),
                };
            }

            $user->update([
                'status' => User::STATUS_SUSPENDED,
                'suspension_reason' => $request->reason,
                'suspended_until' => $suspendedUntil,
                'suspended_by' => Auth::id(),
                'suspended_at' => now(),
            ]);

            // Terminate active sessions
            $this->terminateUserSessions($user);

            return redirect()->back()
                ->with('success', 'User suspended successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to suspend user', [
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to suspend user.');
        }
    }

    /**
     * Admin: Unsuspend user
     */
    public function unsuspend(User $user)
    {
        $this->authorize('manage-users');

        $user->update([
            'status' => User::STATUS_ACTIVE,
            'suspension_reason' => null,
            'suspended_until' => null,
            'suspended_by' => null,
            'suspended_at' => null,
        ]);

        return redirect()->back()
            ->with('success', 'User unsuspended successfully!');
    }

    /**
     * Admin: Force terminate user sessions
     */
    public function terminateSessions(User $user)
    {
        $this->authorize('manage-users');

        try {
            $sessionCount = $this->terminateUserSessions($user);

            return redirect()->back()
                ->with('success', "Terminated {$sessionCount} active sessions.");

        } catch (\Exception $e) {
            Log::error('Failed to terminate user sessions', [
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to terminate sessions.');
        }
    }

    /**
     * Admin: Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $this->authorize('manage-users');

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,suspend,delete,export',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'reason' => 'required_if:action,suspend|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $userIds = $request->user_ids;
        $action = $request->action;

        try {
            switch ($action) {
                case 'activate':
                    User::whereIn('id', $userIds)
                        ->where('status', '!=', User::STATUS_ACTIVE)
                        ->update(['status' => User::STATUS_ACTIVE]);
                    $message = 'Users activated successfully!';
                    break;

                case 'deactivate':
                    // Prevent deactivation of admin users
                    $adminUsers = User::whereIn('id', $userIds)
                        ->role('admin')
                        ->count();
                    
                    if ($adminUsers > 0) {
                        return redirect()->back()
                            ->with('error', 'Cannot deactivate admin users.');
                    }

                    User::whereIn('id', $userIds)
                        ->update(['status' => User::STATUS_INACTIVE]);
                    
                    // Terminate sessions for deactivated users
                    $users = User::whereIn('id', $userIds)->get();
                    foreach ($users as $user) {
                        $this->terminateUserSessions($user);
                    }
                    
                    $message = 'Users deactivated successfully!';
                    break;

                case 'suspend':
                    User::whereIn('id', $userIds)
                        ->update([
                            'status' => User::STATUS_SUSPENDED,
                            'suspension_reason' => $request->reason,
                            'suspended_by' => Auth::id(),
                            'suspended_at' => now(),
                        ]);
                    
                    // Terminate sessions for suspended users
                    $users = User::whereIn('id', $userIds)->get();
                    foreach ($users as $user) {
                        $this->terminateUserSessions($user);
                    }
                    
                    $message = 'Users suspended successfully!';
                    break;

                case 'delete':
                    // Prevent deletion of admin users
                    $adminUsers = User::whereIn('id', $userIds)
                        ->role('admin')
                        ->count();
                    
                    if ($adminUsers > 0) {
                        return redirect()->back()
                            ->with('error', 'Cannot delete admin users.');
                    }

                    User::whereIn('id', $userIds)->delete();
                    $message = 'Users deleted successfully!';
                    break;

                case 'export':
                    return $this->exportUsers($userIds);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Bulk user action failed', [
                'action' => $action,
                'user_ids' => $userIds,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Bulk action failed.');
        }
    }

    /**
     * Admin: Export users
     */
    public function export(Request $request)
    {
        $this->authorize('manage-users');

        $validator = Validator::make($request->all(), [
            'format' => 'required|in:csv,excel,pdf',
            'include_deleted' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $query = User::with('roles');
            
            if (!$request->boolean('include_deleted')) {
                $query->where('status', '!=', 'deleted');
            }

            $users = $query->get();

            return $this->exportUsers($users->pluck('id'), $request->format);

        } catch (\Exception $e) {
            Log::error('User export failed', [
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Export failed.');
        }
    }

    /**
     * Get user statistics
     */
    private function getUserStats(Request $request): array
    {
        $query = User::query();

        // Apply same filters as main query
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return [
            'total_users' => $query->count(),
            'active_users' => (clone $query)->where('status', User::STATUS_ACTIVE)->count(),
            'inactive_users' => (clone $query)->where('status', User::STATUS_INACTIVE)->count(),
            'suspended_users' => (clone $query)->where('status', User::STATUS_SUSPENDED)->count(),
            'verified_email' => (clone $query)->whereNotNull('email_verified_at')->count(),
            'verified_phone' => (clone $query)->whereNotNull('phone_verified_at')->count(),
            'new_today' => User::whereDate('created_at', today())->count(),
            'active_sessions' => Session::active()->count(),
        ];
    }

    /**
     * Get detailed user statistics
     */
    private function getUserDetailStats(User $user): array
    {
        $thirtyDaysAgo = now()->subDays(30);

        return [
            'total_sessions' => $user->sessions()->count(),
            'active_sessions' => $user->sessions()->active()->count(),
            'total_payments' => $user->payments()->count(),
            'successful_payments' => $user->payments()->where('status', 'completed')->count(),
            'total_spent' => $user->payments()->where('status', 'completed')->sum('amount'),
            'sessions_this_month' => $user->sessions()
                ->where('started_at', '>', $thirtyDaysAgo)
                ->count(),
            'spending_this_month' => $user->payments()
                ->where('status', 'completed')
                ->where('created_at', '>', $thirtyDaysAgo)
                ->sum('amount'),
            'avg_session_duration' => $user->sessions()->avg('duration_minutes'),
            'total_data_usage' => $user->sessions()->sum('data_used_mb'),
            'last_login' => $user->last_login_at,
            'subscription_count' => $user->subscriptions()->count(),
            'active_subscriptions' => $user->subscriptions()->active()->count(),
        ];
    }

    /**
     * Terminate all active sessions for a user
     */
    private function terminateUserSessions(User $user): int
    {
        $activeSessions = $user->sessions()->active()->get();
        
        foreach ($activeSessions as $session) {
            app(\App\Services\SessionService::class)->stopSession($session, 'admin_terminated');
        }

        return $activeSessions->count();
    }

    /**
     * Export users to CSV/Excel
     */
    private function exportUsers($userIds, string $format = 'csv')
    {
        $users = User::whereIn('id', $userIds)
            ->with('roles')
            ->get();

        $filename = 'users_export_' . now()->format('Y_m_d_H_i_s');

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID',
                'Name',
                'Email',
                'Phone',
                'Status',
                'Roles',
                'Email Verified',
                'Phone Verified',
                'Created At',
                'Last Login',
            ]);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone,
                    $user->status,
                    $user->roles->pluck('name')->implode(', '),
                    $user->email_verified_at ? 'Yes' : 'No',
                    $user->phone_verified_at ? 'Yes' : 'No',
                    $user->created_at->format('Y-m-d H:i:s'),
                    $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API: Get user for mobile/API
     */
    public function apiShow(User $user)
    {
        $this->authorize('manage-users');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => $user->status,
                'email_verified' => $user->email_verified_at !== null,
                'phone_verified' => $user->phone_verified_at !== null,
                'created_at' => $user->created_at,
                'roles' => $user->roles->pluck('name'),
                'stats' => $this->getUserDetailStats($user),
            ],
        ]);
    }
}
