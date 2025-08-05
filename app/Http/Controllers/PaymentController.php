<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

/**
 * Payment Controller for NetRator WiFi Billing System
 * 
 * Handles payment processing through multiple gateways including
 * Stripe, PayPal, Flutterwave, and M-Pesa mobile money.
 */
class PaymentController extends Controller
{
    private PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Show payment form for a plan
     */
    public function create(Plan $plan)
    {
        if (!$plan->is_active) {
            return redirect()->route('plans.index')
                ->with('error', 'Selected plan is not available.');
        }

        $user = Auth::user();
        
        // Get available payment methods
        $paymentMethods = $this->getAvailablePaymentMethods($user);

        return view('payments.create', compact('plan', 'paymentMethods'));
    }

    /**
     * Process payment initiation
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'payment_method' => 'required|in:stripe,paypal,flutterwave,mpesa',
            'phone_number' => 'required_if:payment_method,mpesa|string',
            'save_payment_method' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $plan = Plan::findOrFail($request->plan_id);

        if (!$plan->is_active) {
            return redirect()->back()
                ->with('error', 'Selected plan is not available.')
                ->withInput();
        }

        try {
            $paymentData = [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price,
                'currency' => $plan->currency,
                'payment_method' => $request->payment_method,
                'metadata' => [
                    'user_agent' => $request->userAgent(),
                    'ip_address' => $request->ip(),
                    'save_payment_method' => $request->boolean('save_payment_method'),
                ],
            ];

            // Add phone number for M-Pesa
            if ($request->payment_method === 'mpesa') {
                $paymentData['metadata']['phone_number'] = $request->phone_number;
            }

            $result = $this->paymentService->initiatePayment($paymentData);

            if ($result['success']) {
                // Redirect to payment gateway or show success message
                if (isset($result['redirect_url'])) {
                    return redirect($result['redirect_url']);
                } else {
                    return redirect()->route('payments.status', $result['payment']->id)
                        ->with('success', $result['message']);
                }
            } else {
                return redirect()->back()
                    ->with('error', $result['message'])
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Payment initiation failed', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'payment_method' => $request->payment_method,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Payment processing failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show payment status
     */
    public function status(Payment $payment)
    {
        $user = Auth::user();

        // Check if user owns the payment or is admin
        if ($payment->user_id !== $user->id && !$user->hasRole(['admin', 'operator'])) {
            abort(403);
        }

        // Update payment status if pending
        if ($payment->status === Payment::STATUS_PENDING) {
            try {
                $this->paymentService->checkPaymentStatus($payment);
                $payment->refresh();
            } catch (\Exception $e) {
                Log::warning('Failed to check payment status', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return view('payments.status', compact('payment'));
    }

    /**
     * Payment success callback
     */
    public function success(Request $request, Payment $payment)
    {
        try {
            $result = $this->paymentService->handleSuccessCallback($payment, $request->all());

            if ($result['success']) {
                return redirect()->route('payments.status', $payment)
                    ->with('success', 'Payment completed successfully!');
            } else {
                return redirect()->route('payments.status', $payment)
                    ->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            Log::error('Payment success callback failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
                'request_data' => $request->all(),
            ]);

            return redirect()->route('payments.status', $payment)
                ->with('error', 'Payment verification failed.');
        }
    }

    /**
     * Payment failure callback
     */
    public function failure(Request $request, Payment $payment)
    {
        try {
            $this->paymentService->handleFailureCallback($payment, $request->all());

            return redirect()->route('payments.status', $payment)
                ->with('error', 'Payment was cancelled or failed.');

        } catch (\Exception $e) {
            Log::error('Payment failure callback failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
                'request_data' => $request->all(),
            ]);

            return redirect()->route('payments.status', $payment)
                ->with('error', 'Payment processing failed.');
        }
    }

    /**
     * Webhook handler for payment gateways
     */
    public function webhook(Request $request, string $gateway)
    {
        try {
            $result = $this->paymentService->handleWebhook($gateway, $request->all(), $request->headers->all());

            if ($result['success']) {
                return response()->json(['status' => 'success'], 200);
            } else {
                return response()->json(['status' => 'error', 'message' => $result['message']], 400);
            }

        } catch (\Exception $e) {
            Log::error('Payment webhook failed', [
                'gateway' => $gateway,
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * User payment history
     */
    public function history(Request $request)
    {
        $user = Auth::user();

        $query = $user->payments()->with('plan');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('method')) {
            $query->where('payment_method', $request->method);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('payments.history', compact('payments'));
    }

    /**
     * Download payment receipt
     */
    public function receipt(Payment $payment)
    {
        $user = Auth::user();

        // Check if user owns the payment or is admin
        if ($payment->user_id !== $user->id && !$user->hasRole(['admin', 'operator'])) {
            abort(403);
        }

        // Only allow receipt download for successful payments
        if ($payment->status !== Payment::STATUS_COMPLETED) {
            return redirect()->back()
                ->with('error', 'Receipt is only available for completed payments.');
        }

        try {
            $pdf = $this->paymentService->generateReceipt($payment);
            
            return $pdf->download("receipt-{$payment->reference}.pdf");

        } catch (\Exception $e) {
            Log::error('Failed to generate receipt', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate receipt.');
        }
    }

    /**
     * Admin: List all payments
     */
    public function adminIndex(Request $request)
    {
        $this->authorize('manage-payments');

        $query = Payment::with(['user', 'plan']);

        // Search by user
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })->orWhere('reference', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('method')) {
            $query->where('payment_method', $request->method);
        }

        // Filter by plan
        if ($request->has('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(50);

        // Get summary statistics
        $stats = $this->getPaymentStats($request);

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    /**
     * Admin: Show payment details
     */
    public function adminShow(Payment $payment)
    {
        $this->authorize('manage-payments');

        $payment->load(['user', 'plan', 'subscription']);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Admin: Refund payment
     */
    public function refund(Request $request, Payment $payment)
    {
        $this->authorize('manage-payments');

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
            'amount' => 'nullable|numeric|min:0.01|max:' . ($payment->amount / 100),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        if ($payment->status !== Payment::STATUS_COMPLETED) {
            return redirect()->back()
                ->with('error', 'Only completed payments can be refunded.');
        }

        try {
            $refundAmount = $request->amount ? $request->amount * 100 : $payment->amount;
            
            $result = $this->paymentService->processRefund($payment, [
                'amount' => $refundAmount,
                'reason' => $request->reason,
                'admin_id' => Auth::id(),
            ]);

            if ($result['success']) {
                return redirect()->back()
                    ->with('success', 'Refund processed successfully!');
            } else {
                return redirect()->back()
                    ->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            Log::error('Payment refund failed', [
                'payment_id' => $payment->id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Refund processing failed.');
        }
    }

    /**
     * Admin: Export payments
     */
    public function export(Request $request)
    {
        $this->authorize('manage-payments');

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,excel,pdf',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $result = $this->paymentService->exportPayments([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'format' => $request->format,
                'filters' => $request->only(['status', 'method', 'plan_id']),
            ]);

            return $result;

        } catch (\Exception $e) {
            Log::error('Payment export failed', [
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Export failed.');
        }
    }

    /**
     * Get available payment methods for user
     */
    private function getAvailablePaymentMethods(User $user): array
    {
        $methods = [];

        // Stripe (International cards)
        if (config('services.stripe.publishable_key')) {
            $methods['stripe'] = [
                'name' => 'Credit/Debit Card',
                'description' => 'Pay with Visa, Mastercard, or other cards',
                'icon' => 'credit-card',
                'enabled' => true,
            ];
        }

        // PayPal
        if (config('services.paypal.client_id')) {
            $methods['paypal'] = [
                'name' => 'PayPal',
                'description' => 'Pay with your PayPal account',
                'icon' => 'paypal',
                'enabled' => true,
            ];
        }

        // Flutterwave (African countries)
        if (config('services.flutterwave.public_key')) {
            $methods['flutterwave'] = [
                'name' => 'Flutterwave',
                'description' => 'Pay with local and international cards',
                'icon' => 'credit-card',
                'enabled' => true,
            ];
        }

        // M-Pesa (Kenya, Tanzania, etc.)
        if (config('services.mpesa.consumer_key')) {
            $methods['mpesa'] = [
                'name' => 'M-Pesa',
                'description' => 'Pay with mobile money',
                'icon' => 'smartphone',
                'enabled' => true,
                'requires_phone' => true,
            ];
        }

        return $methods;
    }

    /**
     * Get payment statistics for admin
     */
    private function getPaymentStats(Request $request): array
    {
        $query = Payment::query();

        // Apply same filters as main query
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return [
            'total_amount' => $query->where('status', Payment::STATUS_COMPLETED)->sum('amount'),
            'total_count' => $query->count(),
            'successful_count' => $query->where('status', Payment::STATUS_COMPLETED)->count(),
            'pending_count' => $query->where('status', Payment::STATUS_PENDING)->count(),
            'failed_count' => $query->where('status', Payment::STATUS_FAILED)->count(),
            'refunded_count' => $query->where('status', Payment::STATUS_REFUNDED)->count(),
        ];
    }

    /**
     * API: Get payment methods
     */
    public function apiPaymentMethods()
    {
        $user = Auth::user();
        $methods = $this->getAvailablePaymentMethods($user);

        return response()->json([
            'success' => true,
            'data' => $methods,
        ]);
    }

    /**
     * API: Check payment status
     */
    public function apiStatus(Payment $payment)
    {
        $user = Auth::user();

        if ($payment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $payment->id,
                'status' => $payment->status,
                'reference' => $payment->reference,
                'amount' => $payment->amount / 100,
                'currency' => $payment->currency,
                'created_at' => $payment->created_at,
                'processed_at' => $payment->processed_at,
            ],
        ]);
    }
}
