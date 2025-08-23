<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlansController extends Controller
{
    public function index()
    {
        // For now, return static plans with Kenyan pricing until database is connected
        $plans = collect([
            (object) [
                'id' => 1,
                'name' => '1 Hour Basic',
                'description' => 'Perfect for quick browsing and messaging',
                'price' => 50,
                'duration_minutes' => 60,
                'data_limit_mb' => 500,
                'speed_limit_kbps' => 1024,
                'created_at' => now(),
            ],
            (object) [
                'id' => 2,
                'name' => '2 Hours Standard',
                'description' => 'Great for social media and light streaming',
                'price' => 90,
                'duration_minutes' => 120,
                'data_limit_mb' => 1024,
                'speed_limit_kbps' => 2048,
                'created_at' => now(),
            ],
            (object) [
                'id' => 3,
                'name' => '12 Hours Daily',
                'description' => 'All-day browsing and productivity',
                'price' => 200,
                'duration_minutes' => 720,
                'data_limit_mb' => 5120,
                'speed_limit_kbps' => 5120,
                'created_at' => now(),
            ],
            (object) [
                'id' => 4,
                'name' => '24 Hours Premium',
                'description' => 'Full day unlimited access',
                'price' => 350,
                'duration_minutes' => 1440,
                'data_limit_mb' => null,
                'speed_limit_kbps' => 10240,
                'created_at' => now(),
            ],
            (object) [
                'id' => 5,
                'name' => '7 Days Weekly',
                'description' => 'One week of unlimited internet',
                'price' => 1500,
                'duration_minutes' => 10080,
                'data_limit_mb' => null,
                'speed_limit_kbps' => 10240,
                'created_at' => now(),
            ],
            (object) [
                'id' => 6,
                'name' => '30 Days Monthly',
                'description' => 'One month of high-speed internet',
                'price' => 4000,
                'duration_minutes' => 43200,
                'data_limit_mb' => null,
                'speed_limit_kbps' => 20480,
                'created_at' => now(),
            ]
        ]);

        return view('admin.plans.index', compact('plans'));
    }    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:time,data,hybrid,subscription',
            'duration_minutes' => 'nullable|integer|min:1',
            'data_limit_mb' => 'nullable|integer|min:1',
            'bandwidth_limit_kbps' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'trial_duration_minutes' => 'nullable|integer|min:1',
            'max_devices' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        Plan::create($validated);

        return redirect()->route('plans.index')
            ->with('success', 'Plan created successfully!');
    }

    public function show(Plan $plan)
    {
        $plan->load(['sessions', 'payments', 'vouchers']);
        
        $stats = [
            'total_sessions' => $plan->sessions()->count(),
            'active_sessions' => $plan->sessions()->where('status', 'active')->count(),
            'total_revenue' => $plan->payments()->where('status', 'completed')->sum('amount'),
            'total_vouchers' => $plan->vouchers()->count(),
            'used_vouchers' => $plan->vouchers()->where('used_count', '>', 0)->count(),
        ];

        return view('admin.plans.show', compact('plan', 'stats'));
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:time,data,hybrid,subscription',
            'duration_minutes' => 'nullable|integer|min:1',
            'data_limit_mb' => 'nullable|integer|min:1',
            'bandwidth_limit_kbps' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'trial_duration_minutes' => 'nullable|integer|min:1',
            'max_devices' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $plan->update($validated);

        return redirect()->route('plans.index')
            ->with('success', 'Plan updated successfully!');
    }

    public function destroy(Plan $plan)
    {
        // Check if plan has active sessions
        if ($plan->sessions()->where('status', 'active')->exists()) {
            return back()->with('error', 'Cannot delete plan with active sessions.');
        }

        $plan->delete();

        return redirect()->route('plans.index')
            ->with('success', 'Plan deleted successfully!');
    }

    public function toggle(Plan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);

        $status = $plan->is_active ? 'activated' : 'deactivated';
        
        return back()->with('success', "Plan {$status} successfully!");
    }

    public function duplicate(Plan $plan)
    {
        $newPlan = $plan->replicate();
        $newPlan->name = $plan->name . ' (Copy)';
        $newPlan->save();

        return redirect()->route('plans.edit', $newPlan)
            ->with('success', 'Plan duplicated successfully! Please review and save.');
    }
}
