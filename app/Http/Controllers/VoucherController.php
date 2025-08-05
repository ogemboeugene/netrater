<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Voucher Controller for NetRator WiFi Billing System
 * 
 * Handles voucher creation, redemption, and management.
 * Supports both time-based and data-based vouchers.
 */
class VoucherController extends Controller
{
    /**
     * Show voucher redemption form
     */
    public function index()
    {
        return view('vouchers.index');
    }

    /**
     * Redeem a voucher
     */
    public function redeem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:12|exists:vouchers,code',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $voucher = Voucher::where('code', $request->code)->first();

        if (!$voucher) {
            return redirect()->back()
                ->with('error', 'Invalid voucher code.')
                ->withInput();
        }

        // Check if voucher is active
        if (!$voucher->is_active) {
            return redirect()->back()
                ->with('error', 'This voucher has been deactivated.')
                ->withInput();
        }

        // Check if voucher has expired
        if ($voucher->expires_at && $voucher->expires_at < now()) {
            return redirect()->back()
                ->with('error', 'This voucher has expired.')
                ->withInput();
        }

        // Check if voucher has been used
        if ($voucher->is_used) {
            return redirect()->back()
                ->with('error', 'This voucher has already been used.')
                ->withInput();
        }

        $user = Auth::user();

        try {
            DB::beginTransaction();

            // Create voucher redemption record
            $redemption = VoucherRedemption::create([
                'voucher_id' => $voucher->id,
                'user_id' => $user->id,
                'redeemed_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Mark voucher as used
            $voucher->update([
                'is_used' => true,
                'used_at' => now(),
                'used_by' => $user->id,
            ]);

            // Create subscription based on voucher
            $subscription = $user->subscriptions()->create([
                'plan_id' => $voucher->plan_id,
                'status' => 'active',
                'starts_at' => now(),
                'expires_at' => $this->calculateExpiryDate($voucher->plan),
                'voucher_id' => $voucher->id,
            ]);

            DB::commit();

            return redirect()->route('user.dashboard')
                ->with('success', "Voucher redeemed successfully! You now have access to {$voucher->plan->name}.");

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Failed to redeem voucher. Please try again.')
                ->withInput();
        }
    }

    /**
     * Admin: List all vouchers
     */
    public function adminIndex(Request $request)
    {
        $this->authorize('manage-vouchers');

        $query = Voucher::with(['plan', 'createdBy', 'usedBy']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('batch_name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            switch ($request->status) {
                case 'active':
                    $query->where('is_active', true)
                          ->where('is_used', false)
                          ->where(function ($q) {
                              $q->whereNull('expires_at')
                                ->orWhere('expires_at', '>', now());
                          });
                    break;
                case 'used':
                    $query->where('is_used', true);
                    break;
                case 'expired':
                    $query->where('expires_at', '<', now())
                          ->where('is_used', false);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
            }
        }

        // Filter by plan
        if ($request->has('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by batch
        if ($request->has('batch')) {
            $query->where('batch_name', $request->batch);
        }

        $vouchers = $query->orderBy('created_at', 'desc')->paginate(50);

        // Get available plans for filter
        $plans = Plan::active()->get();

        // Get batch names for filter
        $batches = Voucher::distinct()->pluck('batch_name')->filter();

        return view('admin.vouchers.index', compact('vouchers', 'plans', 'batches'));
    }

    /**
     * Admin: Show create voucher form
     */
    public function create()
    {
        $this->authorize('manage-vouchers');

        $plans = Plan::active()->get();

        return view('admin.vouchers.create', compact('plans'));
    }

    /**
     * Admin: Generate vouchers
     */
    public function store(Request $request)
    {
        $this->authorize('manage-vouchers');

        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'quantity' => 'required|integer|min:1|max:1000',
            'batch_name' => 'required|string|max:255',
            'expires_at' => 'nullable|date|after:now',
            'prefix' => 'nullable|string|max:4|alpha',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $plan = Plan::findOrFail($request->plan_id);

        try {
            $vouchers = [];
            $prefix = $request->prefix ?: 'NR';

            for ($i = 0; $i < $request->quantity; $i++) {
                $code = $this->generateVoucherCode($prefix);
                
                // Ensure code is unique
                while (Voucher::where('code', $code)->exists()) {
                    $code = $this->generateVoucherCode($prefix);
                }

                $vouchers[] = [
                    'code' => $code,
                    'plan_id' => $plan->id,
                    'batch_name' => $request->batch_name,
                    'expires_at' => $request->expires_at,
                    'is_active' => true,
                    'is_used' => false,
                    'created_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            Voucher::insert($vouchers);

            return redirect()->route('admin.vouchers.batch', ['batch' => $request->batch_name])
                ->with('success', "Generated {$request->quantity} vouchers successfully!");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to generate vouchers. Please try again.')
                ->withInput();
        }
    }

    /**
     * Admin: Show voucher details
     */
    public function show(Voucher $voucher)
    {
        $this->authorize('manage-vouchers');

        $voucher->load(['plan', 'createdBy', 'usedBy', 'redemption']);

        return view('admin.vouchers.show', compact('voucher'));
    }

    /**
     * Admin: Show batch vouchers
     */
    public function batch(Request $request, string $batchName)
    {
        $this->authorize('manage-vouchers');

        $vouchers = Voucher::where('batch_name', $batchName)
            ->with(['plan', 'usedBy'])
            ->orderBy('code')
            ->paginate(100);

        if ($vouchers->isEmpty()) {
            abort(404);
        }

        // Get batch statistics
        $stats = $this->getBatchStats($batchName);

        return view('admin.vouchers.batch', compact('vouchers', 'batchName', 'stats'));
    }

    /**
     * Admin: Export vouchers
     */
    public function export(Request $request, string $batchName)
    {
        $this->authorize('manage-vouchers');

        $vouchers = Voucher::where('batch_name', $batchName)
            ->with('plan')
            ->orderBy('code')
            ->get();

        if ($vouchers->isEmpty()) {
            abort(404);
        }

        $format = $request->get('format', 'csv');

        try {
            switch ($format) {
                case 'pdf':
                    return $this->exportVouchersPDF($vouchers, $batchName);
                case 'excel':
                    return $this->exportVouchersExcel($vouchers, $batchName);
                default:
                    return $this->exportVouchersCSV($vouchers, $batchName);
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Export failed. Please try again.');
        }
    }

    /**
     * Admin: Toggle voucher status
     */
    public function toggleStatus(Voucher $voucher)
    {
        $this->authorize('manage-vouchers');

        if ($voucher->is_used) {
            return redirect()->back()
                ->with('error', 'Cannot modify used vouchers.');
        }

        $voucher->update([
            'is_active' => !$voucher->is_active,
        ]);

        $status = $voucher->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Voucher {$status} successfully!");
    }

    /**
     * Admin: Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $this->authorize('manage-vouchers');

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete,export',
            'voucher_ids' => 'required|array|min:1',
            'voucher_ids.*' => 'exists:vouchers,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $voucherIds = $request->voucher_ids;
        $action = $request->action;

        try {
            switch ($action) {
                case 'activate':
                    Voucher::whereIn('id', $voucherIds)
                        ->where('is_used', false)
                        ->update(['is_active' => true]);
                    $message = 'Vouchers activated successfully!';
                    break;

                case 'deactivate':
                    Voucher::whereIn('id', $voucherIds)
                        ->where('is_used', false)
                        ->update(['is_active' => false]);
                    $message = 'Vouchers deactivated successfully!';
                    break;

                case 'delete':
                    Voucher::whereIn('id', $voucherIds)
                        ->where('is_used', false)
                        ->delete();
                    $message = 'Vouchers deleted successfully!';
                    break;

                case 'export':
                    $vouchers = Voucher::whereIn('id', $voucherIds)
                        ->with('plan')
                        ->orderBy('code')
                        ->get();
                    return $this->exportVouchersCSV($vouchers, 'selected_vouchers');
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Bulk action failed.');
        }
    }

    /**
     * Admin: Voucher analytics
     */
    public function analytics(Request $request)
    {
        $this->authorize('manage-vouchers');

        $period = $request->get('period', 'month');
        [$startDate, $endDate] = $this->getPeriodDates($period);

        $analytics = [
            'total_generated' => Voucher::whereBetween('created_at', [$startDate, $endDate])->count(),
            'total_redeemed' => Voucher::where('is_used', true)
                ->whereBetween('used_at', [$startDate, $endDate])
                ->count(),
            'active_vouchers' => Voucher::where('is_active', true)
                ->where('is_used', false)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->count(),
            'expired_vouchers' => Voucher::where('expires_at', '<', now())
                ->where('is_used', false)
                ->count(),
            'redemption_rate' => $this->getRedemptionRate($startDate, $endDate),
            'popular_plans' => $this->getPopularVoucherPlans($startDate, $endDate),
            'batch_stats' => $this->getBatchesStats($startDate, $endDate),
        ];

        return view('admin.vouchers.analytics', compact('analytics', 'period'));
    }

    /**
     * Generate unique voucher code
     */
    private function generateVoucherCode(string $prefix = 'NR'): string
    {
        // Generate format: PREFIX + 8 random alphanumeric characters
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = $prefix;
        
        for ($i = 0; $i < (12 - strlen($prefix)); $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $code;
    }

    /**
     * Calculate subscription expiry date based on plan
     */
    private function calculateExpiryDate(Plan $plan): \DateTime
    {
        $startDate = now();

        return match ($plan->validity_unit) {
            'minutes' => $startDate->addMinutes($plan->validity_period),
            'hours' => $startDate->addHours($plan->validity_period),
            'days' => $startDate->addDays($plan->validity_period),
            'weeks' => $startDate->addWeeks($plan->validity_period),
            'months' => $startDate->addMonths($plan->validity_period),
            default => $startDate->addDays($plan->validity_period),
        };
    }

    /**
     * Get batch statistics
     */
    private function getBatchStats(string $batchName): array
    {
        $total = Voucher::where('batch_name', $batchName)->count();
        $used = Voucher::where('batch_name', $batchName)->where('is_used', true)->count();
        $active = Voucher::where('batch_name', $batchName)
            ->where('is_active', true)
            ->where('is_used', false)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->count();
        $expired = Voucher::where('batch_name', $batchName)
            ->where('expires_at', '<', now())
            ->where('is_used', false)
            ->count();

        return [
            'total' => $total,
            'used' => $used,
            'active' => $active,
            'expired' => $expired,
            'redemption_rate' => $total > 0 ? round(($used / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get period dates
     */
    private function getPeriodDates(string $period): array
    {
        return match ($period) {
            'today' => [today(), today()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }

    /**
     * Calculate redemption rate
     */
    private function getRedemptionRate($startDate, $endDate): float
    {
        $generated = Voucher::whereBetween('created_at', [$startDate, $endDate])->count();
        $redeemed = Voucher::where('is_used', true)
            ->whereBetween('used_at', [$startDate, $endDate])
            ->count();

        return $generated > 0 ? round(($redeemed / $generated) * 100, 2) : 0;
    }

    /**
     * Get popular voucher plans
     */
    private function getPopularVoucherPlans($startDate, $endDate): array
    {
        return Voucher::where('is_used', true)
            ->whereBetween('used_at', [$startDate, $endDate])
            ->join('plans', 'vouchers.plan_id', '=', 'plans.id')
            ->selectRaw('plans.name, COUNT(*) as redemption_count')
            ->groupBy('plans.id', 'plans.name')
            ->orderBy('redemption_count', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Get batches statistics
     */
    private function getBatchesStats($startDate, $endDate): array
    {
        return Voucher::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('batch_name, COUNT(*) as total, SUM(CASE WHEN is_used = true THEN 1 ELSE 0 END) as redeemed')
            ->groupBy('batch_name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($batch) {
                $batch->redemption_rate = $batch->total > 0 ? round(($batch->redeemed / $batch->total) * 100, 2) : 0;
                return $batch;
            })
            ->toArray();
    }

    /**
     * Export vouchers as CSV
     */
    private function exportVouchersCSV($vouchers, string $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ];

        $callback = function () use ($vouchers) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Code',
                'Plan',
                'Status',
                'Created At',
                'Expires At',
                'Used At',
                'Used By',
            ]);

            foreach ($vouchers as $voucher) {
                fputcsv($file, [
                    $voucher->code,
                    $voucher->plan->name,
                    $voucher->is_used ? 'Used' : ($voucher->is_active ? 'Active' : 'Inactive'),
                    $voucher->created_at->format('Y-m-d H:i:s'),
                    $voucher->expires_at ? $voucher->expires_at->format('Y-m-d H:i:s') : '',
                    $voucher->used_at ? $voucher->used_at->format('Y-m-d H:i:s') : '',
                    $voucher->usedBy ? $voucher->usedBy->name : '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export vouchers as Excel (simplified CSV with .xlsx extension)
     */
    private function exportVouchersExcel($vouchers, string $filename)
    {
        // For simplicity, we'll use CSV format with Excel headers
        // In a real implementation, you'd use a proper Excel library
        return $this->exportVouchersCSV($vouchers, $filename . '.xlsx');
    }

    /**
     * Export vouchers as PDF (simplified implementation)
     */
    private function exportVouchersPDF($vouchers, string $filename)
    {
        // For simplicity, return CSV. In real implementation, use a PDF library
        return $this->exportVouchersCSV($vouchers, $filename . '.pdf');
    }

    /**
     * API: Validate voucher code
     */
    public function apiValidate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:12',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid voucher code format',
            ], 400);
        }

        $voucher = Voucher::where('code', $request->code)
            ->with('plan')
            ->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher not found',
            ], 404);
        }

        $isValid = $voucher->is_active && 
                   !$voucher->is_used && 
                   (!$voucher->expires_at || $voucher->expires_at > now());

        return response()->json([
            'success' => true,
            'data' => [
                'valid' => $isValid,
                'code' => $voucher->code,
                'plan' => [
                    'name' => $voucher->plan->name,
                    'description' => $voucher->plan->description,
                    'validity_text' => $voucher->plan->validity_text,
                    'data_limit_text' => $voucher->plan->data_limit_text,
                ],
                'expires_at' => $voucher->expires_at,
                'message' => $isValid ? 'Voucher is valid' : $this->getVoucherInvalidReason($voucher),
            ],
        ]);
    }

    /**
     * Get reason why voucher is invalid
     */
    private function getVoucherInvalidReason(Voucher $voucher): string
    {
        if (!$voucher->is_active) {
            return 'Voucher has been deactivated';
        }
        
        if ($voucher->is_used) {
            return 'Voucher has already been used';
        }
        
        if ($voucher->expires_at && $voucher->expires_at < now()) {
            return 'Voucher has expired';
        }

        return 'Voucher is invalid';
    }
}
