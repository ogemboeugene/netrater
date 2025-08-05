<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Payment Service for NetRator WiFi Billing System
 * 
 * Handles payment processing across multiple gateways
 * with comprehensive logging and error handling.
 */
class PaymentService
{
    /**
     * Process payment for a plan
     */
    public function processPlanPayment(User $user, Plan $plan, string $gateway, array $paymentData = []): Payment
    {
        $payment = Payment::createPayment([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'currency' => $plan->currency,
            'gateway' => $gateway,
            'metadata' => $paymentData,
        ]);

        try {
            $result = match ($gateway) {
                Payment::GATEWAY_STRIPE => $this->processStripePayment($payment, $paymentData),
                Payment::GATEWAY_PAYPAL => $this->processPayPalPayment($payment, $paymentData),
                Payment::GATEWAY_FLUTTERWAVE => $this->processFlutterwavePayment($payment, $paymentData),
                Payment::GATEWAY_MPESA => $this->processMpesaPayment($payment, $paymentData),
                default => throw new Exception("Unsupported payment gateway: {$gateway}"),
            };

            if ($result['success']) {
                $payment->markAsCompleted($result['transaction_id']);
                $this->activatePlan($user, $plan, $payment);
                Log::info('Payment processed successfully', [
                    'payment_id' => $payment->id,
                    'gateway' => $gateway,
                    'amount' => $payment->amount,
                ]);
            } else {
                $payment->markAsFailed($result['error'] ?? 'Payment processing failed');
                Log::warning('Payment processing failed', [
                    'payment_id' => $payment->id,
                    'gateway' => $gateway,
                    'error' => $result['error'] ?? 'Unknown error',
                ]);
            }
        } catch (Exception $e) {
            $payment->markAsFailed($e->getMessage());
            Log::error('Payment processing exception', [
                'payment_id' => $payment->id,
                'gateway' => $gateway,
                'error' => $e->getMessage(),
            ]);
        }

        return $payment;
    }

    /**
     * Process subscription payment
     */
    public function processSubscriptionPayment(User $user, Plan $plan, string $billingCycle, string $gateway, array $paymentData = []): array
    {
        try {
            $result = match ($gateway) {
                Payment::GATEWAY_STRIPE => $this->createStripeSubscription($user, $plan, $billingCycle, $paymentData),
                default => throw new Exception("Subscription not supported for gateway: {$gateway}"),
            };

            if ($result['success']) {
                $subscription = Subscription::createSubscription([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'stripe_subscription_id' => $result['subscription_id'],
                    'billing_cycle' => $billingCycle,
                    'trial_ends_at' => $result['trial_ends_at'] ?? null,
                ]);

                Log::info('Subscription created successfully', [
                    'subscription_id' => $subscription->id,
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                ]);

                return ['success' => true, 'subscription' => $subscription];
            }

            return $result;
        } catch (Exception $e) {
            Log::error('Subscription creation failed', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage(),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Process Stripe payment
     */
    private function processStripePayment(Payment $payment, array $data): array
    {
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $intent = \Stripe\PaymentIntent::create([
                'amount' => $payment->amount * 100, // Convert to cents
                'currency' => strtolower($payment->currency),
                'payment_method' => $data['payment_method_id'],
                'confirmation_method' => 'manual',
                'confirm' => true,
                'metadata' => [
                    'payment_id' => $payment->id,
                    'user_id' => $payment->user_id,
                    'plan_id' => $payment->plan_id,
                ],
            ]);

            if ($intent->status === 'succeeded') {
                return [
                    'success' => true,
                    'transaction_id' => $intent->id,
                ];
            } elseif ($intent->status === 'requires_action') {
                return [
                    'success' => false,
                    'requires_action' => true,
                    'client_secret' => $intent->client_secret,
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Payment failed: ' . $intent->status,
                ];
            }
        } catch (\Stripe\Exception\CardException $e) {
            return [
                'success' => false,
                'error' => $e->getError()->message,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Create Stripe subscription
     */
    private function createStripeSubscription(User $user, Plan $plan, string $billingCycle, array $data): array
    {
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            // Create or retrieve customer
            $customer = $this->getOrCreateStripeCustomer($user);

            // Attach payment method to customer
            $paymentMethod = \Stripe\PaymentMethod::retrieve($data['payment_method_id']);
            $paymentMethod->attach(['customer' => $customer->id]);

            // Create subscription
            $subscription = \Stripe\Subscription::create([
                'customer' => $customer->id,
                'items' => [[
                    'price_data' => [
                        'currency' => strtolower($plan->currency),
                        'product_data' => [
                            'name' => $plan->name,
                            'description' => $plan->description,
                        ],
                        'unit_amount' => $plan->price * 100,
                        'recurring' => [
                            'interval' => $billingCycle === 'yearly' ? 'year' : 'month',
                        ],
                    ],
                ]],
                'default_payment_method' => $data['payment_method_id'],
                'trial_period_days' => $plan->trial_duration_minutes ? intval($plan->trial_duration_minutes / (24 * 60)) : null,
                'metadata' => [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                ],
            ]);

            return [
                'success' => true,
                'subscription_id' => $subscription->id,
                'trial_ends_at' => $subscription->trial_end ? date('Y-m-d H:i:s', $subscription->trial_end) : null,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get or create Stripe customer
     */
    private function getOrCreateStripeCustomer(User $user): \Stripe\Customer
    {
        // Check if user already has a Stripe customer ID
        if ($user->stripe_customer_id) {
            try {
                return \Stripe\Customer::retrieve($user->stripe_customer_id);
            } catch (Exception $e) {
                // Customer doesn't exist, create new one
            }
        }

        // Create new customer
        $customer = \Stripe\Customer::create([
            'email' => $user->email,
            'name' => $user->name,
            'phone' => $user->phone,
            'metadata' => [
                'user_id' => $user->id,
            ],
        ]);

        // Store customer ID
        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }

    /**
     * Process PayPal payment
     */
    private function processPayPalPayment(Payment $payment, array $data): array
    {
        // PayPal integration would go here
        // This is a placeholder for PayPal SDK integration
        
        return [
            'success' => false,
            'error' => 'PayPal integration not implemented yet',
        ];
    }

    /**
     * Process Flutterwave payment
     */
    private function processFlutterwavePayment(Payment $payment, array $data): array
    {
        try {
            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://api.flutterwave.com/v3/payments',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'tx_ref' => $payment->id,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'redirect_url' => route('payment.callback.flutterwave'),
                    'customer' => [
                        'email' => $payment->user->email,
                        'name' => $payment->user->name,
                        'phonenumber' => $payment->user->phone,
                    ],
                    'customizations' => [
                        'title' => 'NetRator WiFi Plan',
                        'description' => $payment->plan->name,
                        'logo' => asset('images/logo.png'),
                    ],
                ]),
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . config('services.flutterwave.secret_key'),
                    'Content-Type: application/json',
                ],
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            $result = json_decode($response, true);

            if ($httpCode === 200 && $result['status'] === 'success') {
                return [
                    'success' => true,
                    'redirect_url' => $result['data']['link'],
                ];
            }

            return [
                'success' => false,
                'error' => $result['message'] ?? 'Flutterwave payment failed',
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Process M-Pesa payment
     */
    private function processMpesaPayment(Payment $payment, array $data): array
    {
        try {
            // Get access token
            $accessToken = $this->getMpesaAccessToken();
            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Failed to get M-Pesa access token',
                ];
            }

            $timestamp = date('YmdHis');
            $password = base64_encode(config('services.mpesa.shortcode') . config('services.mpesa.passkey') . $timestamp);

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'BusinessShortCode' => config('services.mpesa.shortcode'),
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => $payment->amount,
                    'PartyA' => $data['phone_number'],
                    'PartyB' => config('services.mpesa.shortcode'),
                    'PhoneNumber' => $data['phone_number'],
                    'CallBackURL' => route('payment.callback.mpesa'),
                    'AccountReference' => $payment->id,
                    'TransactionDesc' => 'NetRator WiFi Plan Payment',
                ]),
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                ],
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            $result = json_decode($response, true);

            if ($httpCode === 200 && $result['ResponseCode'] === '0') {
                return [
                    'success' => true,
                    'checkout_request_id' => $result['CheckoutRequestID'],
                ];
            }

            return [
                'success' => false,
                'error' => $result['errorMessage'] ?? 'M-Pesa payment failed',
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get M-Pesa access token
     */
    private function getMpesaAccessToken(): ?string
    {
        try {
            $credentials = base64_encode(config('services.mpesa.consumer_key') . ':' . config('services.mpesa.consumer_secret'));

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Basic ' . $credentials,
                ],
            ]);

            $response = curl_exec($curl);
            curl_close($curl);

            $result = json_decode($response, true);

            return $result['access_token'] ?? null;
        } catch (Exception $e) {
            Log::error('Failed to get M-Pesa access token', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Activate plan for user after successful payment
     */
    private function activatePlan(User $user, Plan $plan, Payment $payment): void
    {
        // This will be handled by the SessionService
        app(SessionService::class)->createSession($user, $plan, null, [
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Process refund
     */
    public function processRefund(Payment $payment, float $amount = null): bool
    {
        $refundAmount = $amount ?? $payment->amount;

        try {
            $result = match ($payment->gateway) {
                Payment::GATEWAY_STRIPE => $this->processStripeRefund($payment, $refundAmount),
                Payment::GATEWAY_PAYPAL => $this->processPayPalRefund($payment, $refundAmount),
                Payment::GATEWAY_FLUTTERWAVE => $this->processFlutterwaveRefund($payment, $refundAmount),
                default => ['success' => false, 'error' => 'Refund not supported for this gateway'],
            };

            if ($result['success']) {
                $payment->markAsRefunded($result['refund_id'] ?? null, $refundAmount);
                Log::info('Refund processed successfully', [
                    'payment_id' => $payment->id,
                    'refund_amount' => $refundAmount,
                ]);
                return true;
            } else {
                Log::warning('Refund processing failed', [
                    'payment_id' => $payment->id,
                    'error' => $result['error'],
                ]);
                return false;
            }
        } catch (Exception $e) {
            Log::error('Refund processing exception', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Process Stripe refund
     */
    private function processStripeRefund(Payment $payment, float $amount): array
    {
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $refund = \Stripe\Refund::create([
                'payment_intent' => $payment->gateway_transaction_id,
                'amount' => $amount * 100, // Convert to cents
            ]);

            return [
                'success' => true,
                'refund_id' => $refund->id,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Process PayPal refund
     */
    private function processPayPalRefund(Payment $payment, float $amount): array
    {
        return [
            'success' => false,
            'error' => 'PayPal refund not implemented yet',
        ];
    }

    /**
     * Process Flutterwave refund
     */
    private function processFlutterwaveRefund(Payment $payment, float $amount): array
    {
        return [
            'success' => false,
            'error' => 'Flutterwave refund not implemented yet',
        ];
    }

    /**
     * Handle payment webhook
     */
    public function handleWebhook(string $gateway, array $payload): bool
    {
        try {
            return match ($gateway) {
                Payment::GATEWAY_STRIPE => $this->handleStripeWebhook($payload),
                Payment::GATEWAY_FLUTTERWAVE => $this->handleFlutterwaveWebhook($payload),
                Payment::GATEWAY_MPESA => $this->handleMpesaWebhook($payload),
                default => false,
            };
        } catch (Exception $e) {
            Log::error('Webhook processing failed', [
                'gateway' => $gateway,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Handle Stripe webhook
     */
    private function handleStripeWebhook(array $payload): bool
    {
        // Stripe webhook handling would go here
        return true;
    }

    /**
     * Handle Flutterwave webhook
     */
    private function handleFlutterwaveWebhook(array $payload): bool
    {
        // Flutterwave webhook handling would go here
        return true;
    }

    /**
     * Handle M-Pesa webhook
     */
    private function handleMpesaWebhook(array $payload): bool
    {
        // M-Pesa webhook handling would go here
        return true;
    }
}
