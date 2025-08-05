<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Plan Controller for NetRator WiFi Billing System
 * 
 * Handles plan management for admin users and plan browsing for customers.
 * Includes CRUD operations, bulk actions, and plan analytics.
 */
class PlanController extends Controller
{
    /**
     * Show all plans to users
     */
    public function index(Request $request)
    {
        $query = Plan::active();

        // Filter by type
        if ($request->has('type') && in_array($request->type, ['time', 'data', 'unlimited'])) {
            $query->where('type', $request->type);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price * 100);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price * 100);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'price');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['price', 'created_at', 'name'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $plans = $query->paginate(12);

        return view('plans.index', compact('plans'));
    }

    /**
     * Show plan details
     */
    public function show(Plan $plan)
    {
        if (!$plan->is_active) {
            abort(404);
        }

        // Get plan usage statistics
        $stats = $this->getPlanStats($plan);

        return view('plans.show', compact('plan', 'stats'));
    }

    /**
     * Admin: List all plans
     */
    public function adminIndex(Request $request)
    {
        $this->authorize('manage-plans');

        $query = Plan::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by type
        if ($request->has('type') && in_array($request->type, ['time', 'data', 'unlimited'])) {
            $query->where('type', $request->type);
        }

        $plans = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Admin: Show create plan form
     */
    public function create()
    {
        $this->authorize('manage-plans');

        return view('admin.plans.create');
    }

    /**
     * Admin: Store new plan
     */
    public function store(Request $request)
    {
        $this->authorize('manage-plans');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:plans',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:time,data,unlimited',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'validity_period' => 'required|integer|min:1',
            'validity_unit' => 'required|in:minutes,hours,days,weeks,months',
            'data_limit_mb' => 'nullable|integer|min:1',
            'speed_limit_download_kbps' => 'nullable|integer|min:1',
            'speed_limit_upload_kbps' => 'nullable|integer|min:1',
            'simultaneous_sessions' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean',
            'features' => 'nullable|array',
            'restrictions' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $planData = $validator->validated();
        $planData['price'] = $planData['price'] * 100; // Convert to cents
        $planData['created_by'] = Auth::id();

        $plan = Plan::create($planData);

        return redirect()->route('admin.plans.show', $plan)
            ->with('success', 'Plan created successfully!');
    }

    /**
     * Admin: Show plan details
     */
    public function adminShow(Plan $plan)
    {
        $this->authorize('manage-plans');

        $stats = $this->getPlanStats($plan);
        $recentSessions = $plan->sessions()
            ->with(['user', 'router'])
            ->orderBy('started_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.plans.show', compact('plan', 'stats', 'recentSessions'));
    }

    /**
     * Admin: Show edit plan form
     */
    public function edit(Plan $plan)
    {
        $this->authorize('manage-plans');

        return view('admin.plans.edit', compact('plan'));
    }

    /**
     * Admin: Update plan
     */
    public function update(Request $request, Plan $plan)
    {
        $this->authorize('manage-plans');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:plans,name,' . $plan->id,
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:time,data,unlimited',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'validity_period' => 'required|integer|min:1',
            'validity_unit' => 'required|in:minutes,hours,days,weeks,months',
            'data_limit_mb' => 'nullable|integer|min:1',
            'speed_limit_download_kbps' => 'nullable|integer|min:1',
            'speed_limit_upload_kbps' => 'nullable|integer|min:1',
            'simultaneous_sessions' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean',
            'features' => 'nullable|array',
            'restrictions' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $planData = $validator->validated();
        $planData['price'] = $planData['price'] * 100; // Convert to cents
        $planData['updated_by'] = Auth::id();

        $plan->update($planData);

        return redirect()->route('admin.plans.show', $plan)
            ->with('success', 'Plan updated successfully!');
    }

    /**
     * Admin: Delete plan
     */
    public function destroy(Plan $plan)
    {
        $this->authorize('manage-plans');

        // Check if plan has active sessions
        $activeSessions = $plan->sessions()->active()->count();
        if ($activeSessions > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete plan with active sessions.');
        }

        // Check if plan has recent payments (within 30 days)
        $recentPayments = $plan->payments()
            ->where('created_at', '>', now()->subDays(30))
            ->count();
            
        if ($recentPayments > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete plan with recent payments. Deactivate instead.');
        }

        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan deleted successfully!');
    }

    /**
     * Admin: Toggle plan status
     */
    public function toggleStatus(Plan $plan)
    {
        $this->authorize('manage-plans');

        $plan->update([
            'is_active' => !$plan->is_active,
            'updated_by' => Auth::id(),
        ]);

        $status = $plan->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Plan {$status} successfully!");
    }

    /**
     * Admin: Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $this->authorize('manage-plans');

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'plan_ids' => 'required|array|min:1',
            'plan_ids.*' => 'exists:plans,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $planIds = $request->plan_ids;
        $action = $request->action;

        switch ($action) {
            case 'activate':
                Plan::whereIn('id', $planIds)->update([
                    'is_active' => true,
                    'updated_by' => Auth::id(),
                ]);
                $message = 'Plans activated successfully!';
                break;

            case 'deactivate':
                Plan::whereIn('id', $planIds)->update([
                    'is_active' => false,
                    'updated_by' => Auth::id(),
                ]);
                $message = 'Plans deactivated successfully!';
                break;

            case 'delete':
                // Check if any plans have active sessions
                $plansWithActiveSessions = Plan::whereIn('id', $planIds)
                    ->whereHas('sessions', function ($query) {
                        $query->active();
                    })
                    ->count();

                if ($plansWithActiveSessions > 0) {
                    return redirect()->back()
                        ->with('error', 'Cannot delete plans with active sessions.');
                }

                Plan::whereIn('id', $planIds)->delete();
                $message = 'Plans deleted successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Admin: Duplicate plan
     */
    public function duplicate(Plan $plan)
    {
        $this->authorize('manage-plans');

        $newPlan = $plan->replicate();
        $newPlan->name = $plan->name . ' (Copy)';
        $newPlan->is_active = false;
        $newPlan->created_by = Auth::id();
        $newPlan->save();

        return redirect()->route('admin.plans.edit', $newPlan)
            ->with('success', 'Plan duplicated successfully! Please review and update as needed.');
    }

    /**
     * Get plan statistics
     */
    private function getPlanStats(Plan $plan): array
    {
        $thirtyDaysAgo = now()->subDays(30);

        return [
            'total_sales' => $plan->payments()->successful()->count(),
            'total_revenue' => $plan->payments()->successful()->sum('amount'),
            'active_sessions' => $plan->sessions()->active()->count(),
            'total_sessions' => $plan->sessions()->count(),
            'avg_session_duration' => $plan->sessions()->avg('duration_minutes'),
            'recent_sales' => $plan->payments()
                ->successful()
                ->where('created_at', '>', $thirtyDaysAgo)
                ->count(),
            'recent_revenue' => $plan->payments()
                ->successful()
                ->where('created_at', '>', $thirtyDaysAgo)
                ->sum('amount'),
            'popularity_rank' => $this->getPlanPopularityRank($plan),
        ];
    }

    /**
     * Get plan popularity rank
     */
    private function getPlanPopularityRank(Plan $plan): int
    {
        $thirtyDaysAgo = now()->subDays(30);
        
        $planSales = Plan::withCount(['payments' => function ($query) use ($thirtyDaysAgo) {
            $query->successful()->where('created_at', '>', $thirtyDaysAgo);
        }])
        ->orderBy('payments_count', 'desc')
        ->pluck('id')
        ->toArray();

        $rank = array_search($plan->id, $planSales);
        return $rank !== false ? $rank + 1 : count($planSales) + 1;
    }

    /**
     * API: Get plans for mobile/API
     */
    public function apiIndex(Request $request)
    {
        $query = Plan::active();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $plans = $query->orderBy('price')->get();

        return response()->json([
            'success' => true,
            'data' => $plans->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'description' => $plan->description,
                    'type' => $plan->type,
                    'price' => $plan->price / 100,
                    'currency' => $plan->currency,
                    'formatted_price' => $plan->formatted_price,
                    'validity_period' => $plan->validity_period,
                    'validity_unit' => $plan->validity_unit,
                    'validity_text' => $plan->validity_text,
                    'data_limit_mb' => $plan->data_limit_mb,
                    'data_limit_text' => $plan->data_limit_text,
                    'speed_limit_download_kbps' => $plan->speed_limit_download_kbps,
                    'speed_limit_upload_kbps' => $plan->speed_limit_upload_kbps,
                    'speed_limit_text' => $plan->speed_limit_text,
                    'features' => $plan->features,
                ];
            }),
        ]);
    }
}
