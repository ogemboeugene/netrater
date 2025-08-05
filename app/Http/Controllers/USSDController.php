<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Models\Payment;
use App\Models\Session;
use App\Services\PaymentService;
use App\Services\SessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * USSD Controller for NetRator WiFi Billing System
 * 
 * Handles USSD interactions for mobile money payments,
 * plan purchases, session management, and user registration.
 * Integrated with Africa's Talking USSD gateway.
 */
class USSDController extends Controller
{
    private PaymentService $paymentService;
    private SessionService $sessionService;

    public function __construct(PaymentService $paymentService, SessionService $sessionService)
    {
        $this->paymentService = $paymentService;
        $this->sessionService = $sessionService;
    }

    /**
     * Handle USSD requests from Africa's Talking
     */
    public function handle(Request $request)
    {
        try {
            // Get USSD parameters
            $sessionId = $request->input('sessionId');
            $serviceCode = $request->input('serviceCode');
            $phoneNumber = $request->input('phoneNumber');
            $text = $request->input('text', '');

            Log::info('USSD Request', [
                'sessionId' => $sessionId,
                'serviceCode' => $serviceCode,
                'phoneNumber' => $phoneNumber,
                'text' => $text,
            ]);

            // Clean phone number
            $phoneNumber = $this->cleanPhoneNumber($phoneNumber);

            // Get or create user session
            $userSession = $this->getUserSession($sessionId, $phoneNumber);

            // Process USSD input
            $response = $this->processUSSDInput($text, $userSession, $phoneNumber);

            // Update user session
            $this->updateUserSession($sessionId, $userSession);

            Log::info('USSD Response', [
                'sessionId' => $sessionId,
                'response' => $response,
            ]);

            return response($response)
                ->header('Content-Type', 'text/plain');

        } catch (\Exception $e) {
            Log::error('USSD Error', [
                'sessionId' => $request->input('sessionId'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response('END Sorry, an error occurred. Please try again.')
                ->header('Content-Type', 'text/plain');
        }
    }

    /**
     * Process USSD input and return appropriate response
     */
    private function processUSSDInput(string $text, array $userSession, string $phoneNumber): string
    {
        $inputs = explode('*', $text);
        $level = count($inputs);
        $currentInput = end($inputs);

        // Main menu
        if ($text === '') {
            return $this->showMainMenu();
        }

        // Level 1: Main menu selection
        if ($level === 1) {
            return $this->handleMainMenuSelection($currentInput, $phoneNumber);
        }

        // Level 2+: Handle based on main menu selection
        $mainSelection = $inputs[0];

        switch ($mainSelection) {
            case '1': // Buy Internet Plans
                return $this->handlePlanPurchase($inputs, $userSession, $phoneNumber);
            
            case '2': // Check Balance/Status
                return $this->handleBalanceCheck($inputs, $phoneNumber);
            
            case '3': // My Sessions
                return $this->handleSessionManagement($inputs, $phoneNumber);
            
            case '4': // Redeem Voucher
                return $this->handleVoucherRedemption($inputs, $phoneNumber);
            
            case '5': // Account Management
                return $this->handleAccountManagement($inputs, $phoneNumber);
            
            case '9': // Help/Support
                return $this->handleSupport($inputs);
            
            default:
                return 'END Invalid selection. Please try again.';
        }
    }

    /**
     * Show main USSD menu
     */
    private function showMainMenu(): string
    {
        return "CON Welcome to NetRator WiFi\n" .
               "1. Buy Internet Plans\n" .
               "2. Check Balance\n" .
               "3. My Sessions\n" .
               "4. Redeem Voucher\n" .
               "5. Account Settings\n" .
               "9. Help & Support";
    }

    /**
     * Handle main menu selection
     */
    private function handleMainMenuSelection(string $selection, string $phoneNumber): string
    {
        switch ($selection) {
            case '1':
                return $this->showAvailablePlans();
            
            case '2':
                return $this->showUserBalance($phoneNumber);
            
            case '3':
                return $this->showUserSessions($phoneNumber);
            
            case '4':
                return "CON Enter voucher code:";
            
            case '5':
                return $this->showAccountMenu();
            
            case '9':
                return $this->showHelpMenu();
            
            default:
                return "END Invalid selection. Please try again.";
        }
    }

    /**
     * Show available plans
     */
    private function showAvailablePlans(): string
    {
        $plans = Plan::active()
            ->orderBy('price')
            ->limit(8)
            ->get();

        if ($plans->isEmpty()) {
            return "END No plans available at the moment.";
        }

        $response = "CON Select a plan:\n";
        foreach ($plans as $index => $plan) {
            $response .= ($index + 1) . ". {$plan->name} - {$plan->formatted_price}\n";
        }
        $response .= "0. Back to main menu";

        return $response;
    }

    /**
     * Handle plan purchase flow
     */
    private function handlePlanPurchase(array $inputs, array $userSession, string $phoneNumber): string
    {
        $level = count($inputs);

        if ($level === 2) {
            // User selected a plan
            $planIndex = (int)$inputs[1] - 1;
            
            if ($inputs[1] === '0') {
                return $this->showMainMenu();
            }

            $plans = Plan::active()->orderBy('price')->limit(8)->get();
            
            if (!isset($plans[$planIndex])) {
                return "END Invalid plan selection.";
            }

            $plan = $plans[$planIndex];
            $userSession['selected_plan_id'] = $plan->id;

            return "CON You selected: {$plan->name}\n" .
                   "Price: {$plan->formatted_price}\n" .
                   "Duration: {$plan->validity_text}\n" .
                   "Data: {$plan->data_limit_text}\n\n" .
                   "1. Pay with M-Pesa\n" .
                   "2. Pay with Airtel Money\n" .
                   "0. Back";
        }

        if ($level === 3) {
            // User selected payment method
            $paymentMethod = $inputs[2];
            
            if ($paymentMethod === '0') {
                return $this->showAvailablePlans();
            }

            if (!in_array($paymentMethod, ['1', '2'])) {
                return "END Invalid payment method.";
            }

            $planId = $userSession['selected_plan_id'] ?? null;
            if (!$planId) {
                return "END Session expired. Please start again.";
            }

            $plan = Plan::find($planId);
            if (!$plan) {
                return "END Plan not found. Please try again.";
            }

            // Get or create user
            $user = $this->getOrCreateUser($phoneNumber);

            // Initiate payment
            $paymentMethodName = $paymentMethod === '1' ? 'mpesa' : 'airtel';
            
            try {
                $payment = $this->paymentService->initiateUSSDPayment([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'amount' => $plan->price,
                    'currency' => $plan->currency,
                    'payment_method' => $paymentMethodName,
                    'phone_number' => $phoneNumber,
                ]);

                if ($payment) {
                    return "CON Payment initiated!\n" .
                           "Amount: {$plan->formatted_price}\n" .
                           "Reference: {$payment->reference}\n\n" .
                           "You will receive a payment prompt on your phone.\n" .
                           "Enter your mobile money PIN to complete.\n\n" .
                           "1. Check payment status\n" .
                           "0. Main menu";
                } else {
                    return "END Payment initiation failed. Please try again.";
                }

            } catch (\Exception $e) {
                Log::error('USSD Payment initiation failed', [
                    'phone' => $phoneNumber,
                    'plan_id' => $plan->id,
                    'error' => $e->getMessage(),
                ]);

                return "END Payment failed. Please try again later.";
            }
        }

        if ($level === 4) {
            // Check payment status or go back
            if ($inputs[3] === '0') {
                return $this->showMainMenu();
            }

            if ($inputs[3] === '1') {
                // Check latest payment status for this user
                $user = $this->getOrCreateUser($phoneNumber);
                $payment = $user->payments()
                    ->where('status', 'pending')
                    ->latest()
                    ->first();

                if (!$payment) {
                    return "END No pending payments found.";
                }

                try {
                    $this->paymentService->checkPaymentStatus($payment);
                    $payment->refresh();

                    if ($payment->status === 'completed') {
                        return "END Payment successful!\n" .
                               "You can now start using your internet plan.\n" .
                               "Reference: {$payment->reference}";
                    } elseif ($payment->status === 'failed') {
                        return "END Payment failed.\n" .
                               "Reference: {$payment->reference}\n" .
                               "Please try again.";
                    } else {
                        return "END Payment is still processing.\n" .
                               "Please wait and try again in a few minutes.";
                    }

                } catch (\Exception $e) {
                    return "END Unable to check payment status. Please try again.";
                }
            }
        }

        return "END Invalid input. Please try again.";
    }

    /**
     * Show user balance and active subscriptions
     */
    private function showUserBalance(string $phoneNumber): string
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (!$user) {
            return "END You don't have an account yet.\n" .
                   "Purchase a plan to get started.";
        }

        $activeSubscriptions = $user->subscriptions()
            ->active()
            ->with('plan')
            ->get();

        if ($activeSubscriptions->isEmpty()) {
            return "END No active plans.\n" .
                   "Purchase a plan to get internet access.";
        }

        $response = "END Your Active Plans:\n\n";
        foreach ($activeSubscriptions as $subscription) {
            $timeLeft = $subscription->expires_at->diffForHumans();
            $response .= "{$subscription->plan->name}\n" .
                        "Expires: {$timeLeft}\n\n";
        }

        return $response;
    }

    /**
     * Show user sessions
     */
    private function showUserSessions(string $phoneNumber): string
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (!$user) {
            return "END You don't have an account yet.";
        }

        $activeSessions = $user->sessions()
            ->active()
            ->with(['plan', 'router'])
            ->get();

        if ($activeSessions->isEmpty()) {
            return "END No active internet sessions.";
        }

        $response = "END Your Active Sessions:\n\n";
        foreach ($activeSessions as $session) {
            $duration = $session->started_at->diffForHumans();
            $dataUsed = $this->formatBytes($session->data_used_mb * 1024 * 1024);
            
            $response .= "Plan: {$session->plan->name}\n" .
                        "Started: {$duration}\n" .
                        "Data Used: {$dataUsed}\n" .
                        "Location: {$session->router->location}\n\n";
        }

        return $response;
    }

    /**
     * Handle voucher redemption
     */
    private function handleVoucherRedemption(array $inputs, string $phoneNumber): string
    {
        if (count($inputs) === 2) {
            $voucherCode = strtoupper($inputs[1]);
            
            if (strlen($voucherCode) !== 12) {
                return "END Invalid voucher code format.\n" .
                       "Voucher codes are 12 characters long.";
            }

            $voucher = \App\Models\Voucher::where('code', $voucherCode)->first();

            if (!$voucher) {
                return "END Voucher code not found.";
            }

            if (!$voucher->is_active || $voucher->is_used) {
                return "END This voucher is no longer valid.";
            }

            if ($voucher->expires_at && $voucher->expires_at < now()) {
                return "END This voucher has expired.";
            }

            // Get or create user
            $user = $this->getOrCreateUser($phoneNumber);

            try {
                // Redeem voucher
                \App\Models\VoucherRedemption::create([
                    'voucher_id' => $voucher->id,
                    'user_id' => $user->id,
                    'redeemed_at' => now(),
                ]);

                $voucher->update([
                    'is_used' => true,
                    'used_at' => now(),
                    'used_by' => $user->id,
                ]);

                // Create subscription
                $user->subscriptions()->create([
                    'plan_id' => $voucher->plan_id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'expires_at' => $this->calculateExpiryDate($voucher->plan),
                    'voucher_id' => $voucher->id,
                ]);

                return "END Voucher redeemed successfully!\n" .
                       "Plan: {$voucher->plan->name}\n" .
                       "You can now access the internet.";

            } catch (\Exception $e) {
                Log::error('USSD Voucher redemption failed', [
                    'phone' => $phoneNumber,
                    'voucher_code' => $voucherCode,
                    'error' => $e->getMessage(),
                ]);

                return "END Voucher redemption failed. Please try again.";
            }
        }

        return "END Invalid voucher code. Please try again.";
    }

    /**
     * Handle account management
     */
    private function handleAccountManagement(array $inputs, string $phoneNumber): string
    {
        if (count($inputs) === 1) {
            return "CON Account Settings:\n" .
                   "1. Update Name\n" .
                   "2. View Account Info\n" .
                   "3. Transaction History\n" .
                   "0. Back to main menu";
        }

        $selection = $inputs[1];

        switch ($selection) {
            case '0':
                return $this->showMainMenu();
            
            case '1':
                return "CON Enter your full name:";
            
            case '2':
                return $this->showAccountInfo($phoneNumber);
            
            case '3':
                return $this->showTransactionHistory($phoneNumber);
            
            default:
                return "END Invalid selection.";
        }
    }

    /**
     * Show account information
     */
    private function showAccountInfo(string $phoneNumber): string
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (!$user) {
            return "END No account found for this number.";
        }

        $totalSpent = $user->payments()
            ->where('status', 'completed')
            ->sum('amount') / 100;

        $totalSessions = $user->sessions()->count();

        return "END Account Information:\n\n" .
               "Name: {$user->name}\n" .
               "Phone: {$user->phone}\n" .
               "Member since: {$user->created_at->format('M Y')}\n" .
               "Total spent: KES {$totalSpent}\n" .
               "Total sessions: {$totalSessions}";
    }

    /**
     * Show transaction history
     */
    private function showTransactionHistory(string $phoneNumber): string
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (!$user) {
            return "END No account found.";
        }

        $payments = $user->payments()
            ->with('plan')
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        if ($payments->isEmpty()) {
            return "END No transactions found.";
        }

        $response = "END Recent Transactions:\n\n";
        foreach ($payments as $payment) {
            $response .= "{$payment->plan->name}\n" .
                        "Amount: {$payment->formatted_amount}\n" .
                        "Date: {$payment->created_at->format('M j, Y')}\n\n";
        }

        return $response;
    }

    /**
     * Handle support requests
     */
    private function handleSupport(array $inputs): string
    {
        if (count($inputs) === 1) {
            return "CON Help & Support:\n" .
                   "1. How to buy plans\n" .
                   "2. Connection issues\n" .
                   "3. Payment problems\n" .
                   "4. Contact support\n" .
                   "0. Back to main menu";
        }

        $selection = $inputs[1];

        switch ($selection) {
            case '0':
                return $this->showMainMenu();
            
            case '1':
                return "END How to buy plans:\n\n" .
                       "1. Dial our USSD code\n" .
                       "2. Select 'Buy Internet Plans'\n" .
                       "3. Choose your preferred plan\n" .
                       "4. Select payment method\n" .
                       "5. Complete payment\n" .
                       "6. Connect to NetRator WiFi";
            
            case '2':
                return "END Connection issues:\n\n" .
                       "1. Ensure you have an active plan\n" .
                       "2. Connect to NetRator WiFi network\n" .
                       "3. Open browser and login\n" .
                       "4. If issues persist, contact support";
            
            case '3':
                return "END Payment problems:\n\n" .
                       "If payment was deducted but plan not activated:\n" .
                       "1. Wait 5-10 minutes\n" .
                       "2. Check balance again\n" .
                       "3. Contact support with transaction ID";
            
            case '4':
                return "END Contact Support:\n\n" .
                       "Call: " . config('netrater.support_phone', '0700123456') . "\n" .
                       "Email: " . config('netrater.support_email', 'support@netrater.com') . "\n" .
                       "Hours: Monday-Friday 8AM-6PM";
            
            default:
                return "END Invalid selection.";
        }
    }

    /**
     * Get or create user session data
     */
    private function getUserSession(string $sessionId, string $phoneNumber): array
    {
        $cacheKey = "ussd_session_{$sessionId}";
        return Cache::get($cacheKey, [
            'phone_number' => $phoneNumber,
            'created_at' => now(),
        ]);
    }

    /**
     * Update user session data
     */
    private function updateUserSession(string $sessionId, array $sessionData): void
    {
        $cacheKey = "ussd_session_{$sessionId}";
        Cache::put($cacheKey, $sessionData, now()->addMinutes(5));
    }

    /**
     * Get or create user by phone number
     */
    private function getOrCreateUser(string $phoneNumber): User
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (!$user) {
            $user = User::create([
                'name' => 'USSD User',
                'phone' => $phoneNumber,
                'email' => null,
                'password' => bcrypt(Str::random(20)),
                'phone_verified_at' => now(),
                'status' => User::STATUS_ACTIVE,
            ]);
        }

        return $user;
    }

    /**
     * Clean phone number format
     */
    private function cleanPhoneNumber(string $phoneNumber): string
    {
        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Convert to international format for Kenya
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
            $phone = '254' . $phone;
        }

        return $phone;
    }

    /**
     * Calculate subscription expiry date
     */
    private function calculateExpiryDate(\App\Models\Plan $plan): \DateTime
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
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Show account menu
     */
    private function showAccountMenu(): string
    {
        return "CON Account Settings:\n" .
               "1. Update Name\n" .
               "2. View Account Info\n" .
               "3. Transaction History\n" .
               "0. Back to main menu";
    }

    /**
     * Show help menu
     */
    private function showHelpMenu(): string
    {
        return "CON Help & Support:\n" .
               "1. How to buy plans\n" .
               "2. Connection issues\n" .
               "3. Payment problems\n" .
               "4. Contact support\n" .
               "0. Back to main menu";
    }
}
