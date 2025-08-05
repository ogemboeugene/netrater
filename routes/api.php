<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Captive Portal API Routes (TODO: Create controllers)
/*
Route::prefix('portal')->group(function () {
    Route::post('/login', 'App\Http\Controllers\CaptivePortalController@login');
    Route::post('/register', 'App\Http\Controllers\CaptivePortalController@register');
    Route::get('/status', 'App\Http\Controllers\CaptivePortalController@status');
    Route::post('/logout', 'App\Http\Controllers\CaptivePortalController@logout');
});
*/

// Payment API Routes (TODO: Create controllers)
/*
Route::prefix('payments')->middleware('auth:sanctum')->group(function () {
    Route::get('/', 'App\Http\Controllers\PaymentController@index');
    Route::post('/', 'App\Http\Controllers\PaymentController@store');
    Route::get('/{payment}', 'App\Http\Controllers\PaymentController@show');
    Route::post('/mpesa/callback', 'App\Http\Controllers\PaymentController@mpesaCallback');
});
*/

// WiFi Session API Routes (TODO: Create controllers)
/*
Route::prefix('sessions')->middleware('auth:sanctum')->group(function () {
    Route::get('/', 'App\Http\Controllers\WifiSessionController@index');
    Route::post('/', 'App\Http\Controllers\WifiSessionController@store');
    Route::get('/{session}', 'App\Http\Controllers\WifiSessionController@show');
    Route::put('/{session}', 'App\Http\Controllers\WifiSessionController@update');
    Route::delete('/{session}', 'App\Http\Controllers\WifiSessionController@destroy');
});
*/

// Package API Routes (TODO: Create controllers)
/*
Route::prefix('packages')->group(function () {
    Route::get('/', 'App\Http\Controllers\PackageController@index');
    Route::get('/{package}', 'App\Http\Controllers\PackageController@show');
});
*/

// Device API Routes (TODO: Create controllers)
/*
Route::prefix('devices')->middleware('auth:sanctum')->group(function () {
    Route::get('/', 'App\Http\Controllers\DeviceController@index');
    Route::post('/', 'App\Http\Controllers\DeviceController@store');
    Route::get('/{device}', 'App\Http\Controllers\DeviceController@show');
    Route::put('/{device}', 'App\Http\Controllers\DeviceController@update');
    Route::delete('/{device}', 'App\Http\Controllers\DeviceController@destroy');
});
*/

// User API Routes (Admin only) (TODO: Create controllers)
/*
Route::prefix('users')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', 'App\Http\Controllers\UserController@index');
    Route::post('/', 'App\Http\Controllers\UserController@store');
    Route::get('/{user}', 'App\Http\Controllers\UserController@show');
    Route::put('/{user}', 'App\Http\Controllers\UserController@update');
    Route::delete('/{user}', 'App\Http\Controllers\UserController@destroy');
});
*/

// Reports API Routes (TODO: Create controllers)
/*
Route::prefix('reports')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/usage', 'App\Http\Controllers\ReportController@usage');
    Route::get('/revenue', 'App\Http\Controllers\ReportController@revenue');
    Route::get('/sessions', 'App\Http\Controllers\ReportController@sessions');
    Route::get('/devices', 'App\Http\Controllers\ReportController@devices');
});
*/

// Notification API Routes (TODO: Create controllers)
/*
Route::prefix('notifications')->middleware('auth:sanctum')->group(function () {
    Route::get('/', 'App\Http\Controllers\NotificationController@index');
    Route::post('/{notification}/read', 'App\Http\Controllers\NotificationController@markAsRead');
});
*/