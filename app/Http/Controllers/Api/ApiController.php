<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Session;
use App\Models\Payment;
use App\Models\Router;
use App\Services\SessionService;
use App\Services\PaymentService;
use App\Services\RouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

/**
 * API Controller for NetRator WiFi Billing System
 * 
 * Provides REST API endpoints for mobile apps, third-party integrations,
 * and webhook handlers for payment gateways and router communications.
 */
class ApiController extends Controller
{
    private SessionService $sessionService;
    private PaymentService $paymentService;
    private RouterService $routerService;

    public function __construct(
        SessionService $sessionService,
        PaymentService $paymentService,
        RouterService $routerService
    ) {
        $this->sessionService = $sessionService;
        $this->paymentService = $paymentService;
        $this->routerService = $routerService;
    }

    /**
     * API Authentication - Login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        $user = User::where('phone', $request->phone)
            ->orWhere('email', $request->phone)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        if ($user->status !== User::STATUS_ACTIVE) {
            return response()->json([
                'success' => false,
                'message' => 'Account is not active',
            ], 403);
        }

        // Create API token
        $token = $user->createToken('api-token')->plainTextToken;

        // Update last login
        $user->update(['last_login_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'email_verified' => $user->email_verified_at !== null,
                    'phone_verified' => $user->phone_verified_at !== null,
                ],
                'token' => $token,
            ],
        ]);
    }

    /**
     * API Authentication - Register
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users',
            'phone' => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'status' => User::STATUS_ACTIVE,
            ]);

            // Create API token
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'email_verified' => false,
                        'phone_verified' => false,
                    ],
                    'token' => $token,
                ],
            ], 201);

        } catch (\Exception $e) {
            Log::error('API Registration failed', [
                'phone' => $request->phone,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
            ], 500);
        }
    }

    /**
     * API Authentication - Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
        ]);
    }

    /**
     * Get user profile
     */
    public function profile(Request $request)
    {
        $user = $request->user();

        $activeSubscriptions = $user->subscriptions()
            ->active()
            ->with('plan')
            ->get();

        $activeSessions = $user->sessions()
            ->active()
            ->with(['plan', 'router'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'email_verified' => $user->email_verified_at !== null,
                    'phone_verified' => $user->phone_verified_at !== null,
                    'created_at' => $user->created_at,
                ],
                'active_subscriptions' => $activeSubscriptions->map(function ($subscription) {
                    return [
                        'id' => $subscription->id,
                        'plan' => [
                            'id' => $subscription->plan->id,
                            'name' => $subscription->plan->name,
                            'type' => $subscription->plan->type,
                            'data_limit_text' => $subscription->plan->data_limit_text,
                            'validity_text' => $subscription->plan->validity_text,
                        ],
                        'expires_at' => $subscription->expires_at,
                        'time_remaining' => $subscription->expires_at->diffForHumans(),
                    ];
                }),
                'active_sessions' => $activeSessions->map(function ($session) {
                    return [
                        'id' => $session->id,
                        'started_at' => $session->started_at,
                        'duration_minutes' => $session->duration_minutes,
                        'data_used_mb' => $session->data_used_mb,
                        'plan_name' => $session->plan->name,
                        'router_location' => $session->router->location,
                    ];
                }),
            ],
        ]);
    }

    /**
     * Get available plans
     */
    public function plans(Request $request)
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
                    'validity_text' => $plan->validity_text,
                    'data_limit_text' => $plan->data_limit_text,
                    'speed_limit_text' => $plan->speed_limit_text,
                    'features' => $plan->features,
                ];
            }),
        ]);
    }

    /**
     * Start internet session
     */
    public function startSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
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

        $user = $request->user();
        $plan = Plan::findOrFail($request->plan_id);

        // Check active subscription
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

        try {
            $router = $this->routerService->selectOptimalRouter();
            if (!$router) {
                return response()->json([
                    'success' => false,
                    'message' => 'No available routers',
                ], 503);
            }

            $session = $this->sessionService->startSession([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'router_id' => $router->id,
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
                    'plan_name' => $plan->name,
                    'router_location' => $router->location,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('API Session start failed', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to start session',
            ], 500);
        }
    }

    /**
     * Stop internet session
     */
    public function stopSession(Request $request, Session $session)
    {
        $user = $request->user();

        if ($session->user_id !== $user->id) {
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
                    'duration_minutes' => $session->duration_minutes,
                    'data_used_mb' => $session->data_used_mb,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('API Session stop failed', [
                'session_id' => $session->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to stop session',
            ], 500);
        }
    }

    /**
     * Get session status
     */
    public function sessionStatus(Request $request, Session $session)
    {
        $user = $request->user();

        if ($session->user_id !== $user->id) {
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
            'duration_minutes' => $session->duration_minutes,
            'data_used_mb' => $session->data_used_mb,
            'plan_name' => $session->plan->name,
            'router_location' => $session->router->location,
        ];

        // Add live data for active sessions
        if ($session->isActive()) {
            try {
                $liveData = $this->sessionService->getLiveSessionData($session);
                $sessionData = array_merge($sessionData, $liveData);
            } catch (\Exception $e) {
                // Continue without live data
            }
        }

        return response()->json([
            'success' => true,
            'data' => $sessionData,
        ]);
    }

    /**
     * Initiate payment
     */
    public function initiatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'payment_method' => 'required|in:mpesa,airtel,stripe,paypal',
            'phone_number' => 'required_if:payment_method,mpesa,airtel|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        $user = $request->user();
        $plan = Plan::findOrFail($request->plan_id);

        try {
            $paymentData = [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price,
                'currency' => $plan->currency,
                'payment_method' => $request->payment_method,
                'metadata' => [
                    'api_initiated' => true,
                    'user_agent' => $request->userAgent(),
                    'ip_address' => $request->ip(),
                ],
            ];

            if (in_array($request->payment_method, ['mpesa', 'airtel'])) {
                $paymentData['metadata']['phone_number'] = $request->phone_number;
            }

            $result = $this->paymentService->initiatePayment($paymentData);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'data' => [
                        'payment_id' => $result['payment']->id,
                        'reference' => $result['payment']->reference,
                        'redirect_url' => $result['redirect_url'] ?? null,
                    ],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('API Payment initiation failed', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment initiation failed',
            ], 500);
        }
    }

    /**
     * Check payment status
     */
    public function checkPayment(Request $request, Payment $payment)
    {
        $user = $request->user();

        if ($payment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            if ($payment->status === Payment::STATUS_PENDING) {
                $this->paymentService->checkPaymentStatus($payment);
                $payment->refresh();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $payment->id,
                    'reference' => $payment->reference,
                    'status' => $payment->status,
                    'amount' => $payment->amount / 100,
                    'currency' => $payment->currency,
                    'plan_name' => $payment->plan->name,
                    'created_at' => $payment->created_at,
                    'processed_at' => $payment->processed_at,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('API Payment status check failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check payment status',
            ], 500);
        }
    }

    /**
     * Get payment history
     */
    public function paymentHistory(Request $request)
    {
        $user = $request->user();

        $payments = $user->payments()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'reference' => $payment->reference,
                    'status' => $payment->status,
                    'amount' => $payment->amount / 100,
                    'currency' => $payment->currency,
                    'payment_method' => $payment->payment_method,
                    'plan_name' => $payment->plan->name,
                    'created_at' => $payment->created_at,
                    'processed_at' => $payment->processed_at,
                ];
            }),
        ]);
    }

    /**
     * Get session history
     */
    public function sessionHistory(Request $request)
    {
        $user = $request->user();

        $sessions = $user->sessions()
            ->with(['plan', 'router'])
            ->orderBy('started_at', 'desc')
            ->limit(50)
            ->get();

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
                    'plan_name' => $session->plan->name,
                    'router_location' => $session->router->location,
                ];
            }),
        ]);
    }

    /**
     * Router API - Authentication
     */
    public function routerAuth(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
            'mac_address' => 'required|mac_address',
            'router_ip' => 'required|ip',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 400);
        }

        // Find user by credentials
        $user = User::where('phone', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        // Check if user has active subscription
        $activeSubscription = $user->subscriptions()->active()->first();
        if (!$activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription',
            ], 403);
        }

        // Check session limits
        $activeSessions = $user->activeSessions()->count();
        $sessionLimit = $activeSubscription->plan->simultaneous_sessions ?? 1;
        
        if ($activeSessions >= $sessionLimit) {
            return response()->json([
                'success' => false,
                'message' => 'Session limit reached',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Authentication successful',
            'data' => [
                'user_id' => $user->id,
                'plan' => [
                    'id' => $activeSubscription->plan->id,
                    'name' => $activeSubscription->plan->name,
                    'type' => $activeSubscription->plan->type,
                    'data_limit_mb' => $activeSubscription->plan->data_limit_mb,
                    'speed_limit_download_kbps' => $activeSubscription->plan->speed_limit_download_kbps,
                    'speed_limit_upload_kbps' => $activeSubscription->plan->speed_limit_upload_kbps,
                ],
                'subscription_expires_at' => $activeSubscription->expires_at,
            ],
        ]);
    }

    /**
     * Router API - Start session
     */
    public function routerStartSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'mac_address' => 'required|mac_address',
            'ip_address' => 'required|ip',
            'router_ip' => 'required|ip',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $router = Router::where('ip_address', $request->router_ip)->first();
            if (!$router) {
                return response()->json([
                    'success' => false,
                    'message' => 'Router not found',
                ], 404);
            }

            $user = User::find($request->user_id);
            $activeSubscription = $user->subscriptions()
                ->where('plan_id', $request->plan_id)
                ->active()
                ->first();

            if (!$activeSubscription) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active subscription',
                ], 403);
            }

            $session = $this->sessionService->startSession([
                'user_id' => $user->id,
                'plan_id' => $request->plan_id,
                'router_id' => $router->id,
                'mac_address' => $request->mac_address,
                'subscription_id' => $activeSubscription->id,
                'ip_address' => $request->ip_address,
                'user_agent' => 'Router API',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'session_id' => $session->id,
                    'expires_at' => $session->expires_at,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Router session start failed', [
                'user_id' => $request->user_id,
                'router_ip' => $request->router_ip,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Session start failed',
            ], 500);
        }
    }

    /**
     * Router API - Update session data
     */
    public function routerUpdateSession(Request $request, Session $session)
    {
        $validator = Validator::make($request->all(), [
            'data_used_mb' => 'required|numeric|min:0',
            'router_ip' => 'required|ip',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $router = Router::where('ip_address', $request->router_ip)->first();
            if (!$router || $session->router_id !== $router->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized router',
                ], 403);
            }

            $this->sessionService->updateSessionData($session, [
                'data_used_mb' => $request->data_used_mb,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Session updated',
            ]);

        } catch (\Exception $e) {
            Log::error('Router session update failed', [
                'session_id' => $session->id,
                'router_ip' => $request->router_ip,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Session update failed',
            ], 500);
        }
    }

    /**
     * System status for monitoring
     */
    public function systemStatus()
    {
        try {
            $status = [
                'status' => 'healthy',
                'timestamp' => now(),
                'stats' => [
                    'active_sessions' => Session::active()->count(),
                    'online_routers' => Router::active()
                        ->where('last_seen_at', '>', now()->subMinutes(5))
                        ->count(),
                    'total_users' => User::where('status', User::STATUS_ACTIVE)->count(),
                    'payments_today' => Payment::whereDate('created_at', today())->count(),
                ],
            ];

            return response()->json($status);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'System health check failed',
                'timestamp' => now(),
            ], 500);
        }
    }
}
