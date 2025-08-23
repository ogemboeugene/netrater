<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Health check route
Route::get('/status', function () {
    return response()->json([
        'status' => 'ok',
        'application' => 'NetRator WiFi Billing System',
        'version' => '1.0.0',
        'timestamp' => now()->toISOString(),
        'server_time' => now()->format('Y-m-d H:i:s'),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version(),
        'environment' => app()->environment(),
    ]);
})->name('status');

// Captive Portal Routes
Route::prefix('portal')->group(function () {
    Route::get('/', function () {
        return view('portal.index');
    })->name('portal.index');
    Route::get('/login', function () {
        return view('portal.login');
    })->name('portal.login');
    Route::get('/register', function () {
        return view('portal.register');
    })->name('portal.register');
    Route::get('/packages', function () {
        return view('portal.packages');
    })->name('portal.packages');
    Route::get('/payment/{package}', function ($package) {
        return view('portal.payment', compact('package'));
    })->name('portal.payment');
    Route::get('/success', function () {
        return view('portal.success');
    })->name('portal.success');
    Route::get('/terms', function () {
        return view('portal.terms');
    })->name('portal.terms');
});

// Add a direct route for 'portal' that the template expects
Route::get('/portal', function () {
    return view('portal.index');
})->name('portal');

// Plans/Packages Routes
Route::prefix('admin/plans')->name('plans.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\PlansController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\PlansController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\PlansController::class, 'store'])->name('store');
    Route::get('/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'show'])->name('show');
    Route::get('/{plan}/edit', [App\Http\Controllers\Admin\PlansController::class, 'edit'])->name('edit');
    Route::put('/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'update'])->name('update');
    Route::delete('/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'destroy'])->name('destroy');
    Route::post('/{plan}/toggle', [App\Http\Controllers\Admin\PlansController::class, 'toggle'])->name('toggle');
    Route::post('/{plan}/duplicate', [App\Http\Controllers\Admin\PlansController::class, 'duplicate'])->name('duplicate');
});

// Public plans route (for the welcome page)
Route::get('/plans', [App\Http\Controllers\PlanController::class, 'index'])->name('plans.index');
Route::get('/plans/{plan}', [App\Http\Controllers\PlanController::class, 'show'])->name('plans.show');
Route::get('/plans/{plan}/select', [App\Http\Controllers\PlanController::class, 'selectPlan'])->name('plans.select');
Route::post('/plans/purchase', [App\Http\Controllers\PlanController::class, 'purchase'])->name('plans.purchase');

// Payment result routes
Route::get('/payment/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [App\Http\Controllers\PaymentController::class, 'failure'])->name('payment.failed');
Route::get('/payment/status', [App\Http\Controllers\PaymentController::class, 'status'])->name('payment.status');

// Payment routes
Route::get('/payment/{plan}', [App\Http\Controllers\PaymentController::class, 'create'])->name('payment.create');
Route::post('/payment/initiate', [App\Http\Controllers\PaymentController::class, 'store'])->name('payment.store');
Route::get('/payment/status/{payment}', [App\Http\Controllers\PaymentController::class, 'status'])->name('payment.status');
Route::post('/payment/callback/mpesa', [App\Http\Controllers\PaymentController::class, 'mpesaCallback'])->name('payment.mpesa.callback');

// Registration routes
Route::get('/register', function () {
    return view('portal.register');
})->name('register');

Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register.store');

// Voucher routes
Route::get('/vouchers', function () {
    return view('portal.vouchers');
})->name('portal.vouchers');

Route::get('/help', function () {
    return view('portal.help');
})->name('portal.help');

Route::get('/network-status', function () {
    return view('portal.network-status');
})->name('portal.network-status');

// Company pages
Route::get('/about', function () {
    return view('company.about');
})->name('company.about');

Route::get('/contact', function () {
    return view('company.contact');
})->name('company.contact');

Route::get('/careers', function () {
    return view('company.careers');
})->name('company.careers');

Route::get('/partners', function () {
    return view('company.partners');
})->name('company.partners');

Route::get('/blog', function () {
    return view('company.blog');
})->name('company.blog');

// Legal pages
Route::get('/privacy', function () {
    return view('legal.privacy');
})->name('legal.privacy');

Route::get('/terms', function () {
    return view('legal.terms');
})->name('legal.terms');

Route::get('/cookies', function () {
    return view('legal.cookies');
})->name('legal.cookies');

// Support pages
Route::get('/support', function () {
    return view('support.portal');
})->name('support.portal');

Route::get('/system-status', function () {
    return view('support.system-status');
})->name('support.system-status');

Route::get('/api-docs', function () {
    return view('support.api-docs');
})->name('support.api-docs');

// Authentication Routes
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login.redirect');
Route::get('/admin/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Language switching routes
Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');
Route::get('/api/language/current', [App\Http\Controllers\LanguageController::class, 'current'])->name('language.current');
Route::get('/api/language/supported', [App\Http\Controllers\LanguageController::class, 'supported'])->name('language.supported');

Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

// Dashboard API routes
Route::prefix('api/dashboard')->middleware('auth')->group(function () {
    Route::get('/stats', [App\Http\Controllers\Admin\DashboardController::class, 'apiStats']);
    Route::get('/revenue-chart', [App\Http\Controllers\Admin\DashboardController::class, 'revenueChart']);
    Route::get('/usage-chart', [App\Http\Controllers\Admin\DashboardController::class, 'usageChart']);
    Route::get('/top-plans', [App\Http\Controllers\Admin\DashboardController::class, 'topPlans']);
    Route::get('/system-health', [App\Http\Controllers\Admin\DashboardController::class, 'systemHealth']);
});

// Health check route (keep this simple)
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
})->name('health.check');

// Admin routes (protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Plans Management
    Route::get('/plans', [App\Http\Controllers\Admin\PlansController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [App\Http\Controllers\Admin\PlansController::class, 'create'])->name('plans.create');
    Route::post('/plans', [App\Http\Controllers\Admin\PlansController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'show'])->name('plans.show');
    Route::get('/plans/{plan}/edit', [App\Http\Controllers\Admin\PlansController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [App\Http\Controllers\Admin\PlansController::class, 'destroy'])->name('plans.destroy');
    Route::post('/plans/{plan}/toggle', [App\Http\Controllers\Admin\PlansController::class, 'toggle'])->name('plans.toggle');
    Route::post('/plans/{plan}/duplicate', [App\Http\Controllers\Admin\PlansController::class, 'duplicate'])->name('plans.duplicate');
    
    // Vouchers Management
    Route::get('/vouchers', [App\Http\Controllers\Admin\VouchersController::class, 'index'])->name('vouchers.index');
    Route::get('/vouchers/create', [App\Http\Controllers\Admin\VouchersController::class, 'create'])->name('vouchers.create');
    Route::post('/vouchers', [App\Http\Controllers\Admin\VouchersController::class, 'store'])->name('vouchers.store');
    Route::get('/vouchers/{voucher}', [App\Http\Controllers\Admin\VouchersController::class, 'show'])->name('vouchers.show');
    Route::delete('/vouchers/{voucher}', [App\Http\Controllers\Admin\VouchersController::class, 'destroy'])->name('vouchers.destroy');
    Route::delete('/vouchers/bulk-delete', [App\Http\Controllers\Admin\VouchersController::class, 'bulkDelete'])->name('vouchers.bulk-delete');
    Route::get('/vouchers/export', [App\Http\Controllers\Admin\VouchersController::class, 'export'])->name('vouchers.export');
    
    // Payments Management
    Route::get('/payments', [App\Http\Controllers\Admin\PaymentsController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [App\Http\Controllers\Admin\PaymentsController::class, 'show'])->name('payments.show');
    Route::put('/payments/{payment}', [App\Http\Controllers\Admin\PaymentsController::class, 'update'])->name('payments.update');
    Route::post('/payments/{payment}/refund', [App\Http\Controllers\Admin\PaymentsController::class, 'refund'])->name('payments.refund');
    Route::get('/payments/export', [App\Http\Controllers\Admin\PaymentsController::class, 'export'])->name('payments.export');
    Route::get('/payments/analytics', [App\Http\Controllers\Admin\PaymentsController::class, 'analytics'])->name('payments.analytics');
    
    // Sessions Management
    Route::get('/sessions', [App\Http\Controllers\Admin\SessionsController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/{session}', [App\Http\Controllers\Admin\SessionsController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{session}/terminate', [App\Http\Controllers\Admin\SessionsController::class, 'terminate'])->name('sessions.terminate');
    Route::delete('/sessions/bulk-terminate', [App\Http\Controllers\Admin\SessionsController::class, 'bulkTerminate'])->name('sessions.bulk-terminate');
    Route::get('/sessions/analytics', [App\Http\Controllers\Admin\SessionsController::class, 'analytics'])->name('sessions.analytics');
    Route::get('/sessions/export', [App\Http\Controllers\Admin\SessionsController::class, 'export'])->name('sessions.export');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/revenue', [App\Http\Controllers\Admin\ReportsController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/usage', [App\Http\Controllers\Admin\ReportsController::class, 'usage'])->name('reports.usage');
    Route::get('/reports/users', [App\Http\Controllers\Admin\ReportsController::class, 'users'])->name('reports.users');
    Route::get('/reports/plans', [App\Http\Controllers\Admin\ReportsController::class, 'plans'])->name('reports.plans');
    Route::get('/reports/vouchers', [App\Http\Controllers\Admin\ReportsController::class, 'vouchers'])->name('reports.vouchers');
    Route::get('/reports/system', [App\Http\Controllers\Admin\ReportsController::class, 'system'])->name('reports.system');
});
