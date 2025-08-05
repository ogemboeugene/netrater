@extends('layouts.app')

@section('title', 'Vouchers - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800">
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-4">
                WiFi <span class="bg-gradient-to-r from-blue-600 to-teal-600 bg-clip-text text-transparent">Vouchers</span>
            </h1>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Redeem your voucher code to access instant WiFi
            </p>
        </div>

        <!-- Voucher Redemption Card -->
        <div class="max-w-lg mx-auto">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2m-2-2h-6m6 0v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6a2 2 0 012-2m6 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m6 0H9"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Redeem Voucher</h2>
                    <p class="text-slate-600 dark:text-slate-400">Enter your voucher code below</p>
                </div>

                <form class="space-y-6">
                    @csrf
                    <div>
                        <label for="voucher_code" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Voucher Code
                        </label>
                        <input type="text" 
                               id="voucher_code" 
                               name="voucher_code" 
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                               placeholder="Enter voucher code"
                               required>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white font-semibold py-3 px-6 rounded-xl hover:from-blue-700 hover:to-teal-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Redeem Voucher
                    </button>
                </form>

                <!-- QR Code Scanner Option -->
                <div class="mt-8 pt-8 border-t border-slate-200 dark:border-slate-700">
                    <div class="text-center">
                        <p class="text-slate-600 dark:text-slate-400 mb-4">Or scan QR code</p>
                        <button class="inline-flex items-center px-6 py-3 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            Scan QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sample Vouchers (for demo) -->
        <div class="mt-16 max-w-4xl mx-auto">
            <h3 class="text-2xl font-bold text-center text-slate-900 dark:text-white mb-8">Sample Vouchers</h3>
            <div class="grid md:grid-cols-3 gap-6">
                <!-- 1 Hour Voucher -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-900 dark:text-white mb-2">1 Hour Access</h4>
                        <p class="text-2xl font-bold text-blue-600 mb-2">$2</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">High-speed internet for 1 hour</p>
                        <div class="bg-slate-100 dark:bg-slate-700 rounded-lg p-3">
                            <code class="text-sm font-mono text-slate-900 dark:text-white">WIFI-1H-DEMO</code>
                        </div>
                    </div>
                </div>

                <!-- 1 Day Voucher -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Daily Pass</h4>
                        <p class="text-2xl font-bold text-teal-600 mb-2">$10</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">24-hour unlimited access</p>
                        <div class="bg-slate-100 dark:bg-slate-700 rounded-lg p-3">
                            <code class="text-sm font-mono text-slate-900 dark:text-white">WIFI-24H-DEMO</code>
                        </div>
                    </div>
                </div>

                <!-- Weekly Voucher -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Weekly Pass</h4>
                        <p class="text-2xl font-bold text-orange-600 mb-2">$25</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">7-day premium access</p>
                        <div class="bg-slate-100 dark:bg-slate-700 rounded-lg p-3">
                            <code class="text-sm font-mono text-slate-900 dark:text-white">WIFI-7D-DEMO</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
