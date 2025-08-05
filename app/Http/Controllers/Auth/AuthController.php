<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Authentication Controller for NetRator WiFi Billing System
 * 
 * Handles user authentication including login, registration,
 * and captive portal access.
 */
class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'remember' => 'boolean',
        ]);

        $remember = $request->boolean('remember');

        // Check rate limiting
        $key = 'login_attempts:' . $request->ip();
        $attempts = cache()->get($key, 0);
        
        if ($attempts >= config('netrater.security.login_rate_limit', 5)) {
            throw ValidationException::withMessages([
                'email' => ['Too many login attempts. Please try again later.'],
            ]);
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Clear login attempts
            cache()->forget($key);
            
            // Update last login
            Auth::user()->updateLastLogin();
            
            // Check user status
            if (!Auth::user()->isActive()) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => ['Your account has been suspended.'],
                ]);
            }

            return redirect()->intended(route('dashboard'));
        }

        // Increment login attempts
        cache()->put($key, $attempts + 1, now()->addMinutes(15));

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => User::STATUS_ACTIVE,
        ]);

        // Assign default role
        $user->assignRole('end-user');

        // Send email verification if required
        if (config('netrater.security.require_email_verification')) {
            $user->sendEmailVerificationNotification();
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }

    /**
     * Handle captive portal login
     */
    public function captiveLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Store captive portal context
        $request->session()->put('captive_portal', true);
        $request->session()->put('mac_address', $request->input('mac'));
        $request->session()->put('ip_address', $request->input('ip'));
        $request->session()->put('user_agent', $request->userAgent());

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            if (!$user->isActive()) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been suspended.',
                ], 403);
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('captive.plans'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials.',
        ], 401);
    }

    /**
     * Handle captive portal registration
     */
    public function captiveRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => User::STATUS_ACTIVE,
        ]);

        $user->assignRole('end-user');

        // Store captive portal context
        $request->session()->put('captive_portal', true);
        $request->session()->put('mac_address', $request->input('mac'));
        $request->session()->put('ip_address', $request->input('ip'));
        $request->session()->put('user_agent', $request->userAgent());

        Auth::login($user);

        return response()->json([
            'success' => true,
            'redirect_url' => route('captive.plans'),
        ]);
    }

    /**
     * Handle guest access
     */
    public function guestAccess(Request $request)
    {
        if (!config('netrater.captive_portal.guest_access_enabled')) {
            return response()->json([
                'success' => false,
                'message' => 'Guest access is not enabled.',
            ], 403);
        }

        // Create temporary guest user
        $guestUser = User::create([
            'name' => 'Guest User',
            'email' => 'guest_' . time() . '@temporary.local',
            'password' => Hash::make(str()->random(32)),
            'status' => User::STATUS_ACTIVE,
        ]);

        $guestUser->assignRole('guest');

        // Store captive portal context
        $request->session()->put('captive_portal', true);
        $request->session()->put('guest_access', true);
        $request->session()->put('mac_address', $request->input('mac'));
        $request->session()->put('ip_address', $request->input('ip'));
        $request->session()->put('user_agent', $request->userAgent());

        Auth::login($guestUser);

        return response()->json([
            'success' => true,
            'redirect_url' => route('captive.plans'),
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logged out successfully']);
        }

        return redirect()->route('home');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link
     */
    public function sendPasswordResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We could not find a user with that email address.']);
        }

        // Send password reset notification
        $user->sendPasswordResetNotification(
            app('auth.password.broker')->createToken($user)
        );

        return back()->with('status', 'Password reset link sent to your email.');
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Verify email
     */
    public function verifyEmail(Request $request)
    {
        $user = User::find($request->route('id'));

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Invalid verification link.']);
        }

        if (!hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            return redirect()->route('login')->withErrors(['email' => 'Invalid verification link.']);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('success', 'Email already verified.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route('dashboard')->with('success', 'Email verified successfully.');
    }

    /**
     * Resend email verification
     */
    public function resendEmailVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return back()->with('success', 'Email already verified.');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Verification link sent to your email.');
    }
}
