@extends('layouts.app')

@section('title', 'Payment Successful - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 text-center">
            <!-- Success Icon -->
            <div class="mx-auto w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </div>

            <!-- Success Message -->
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Payment Successful!</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-8">Your payment has been processed successfully and your internet voucher is ready.</p>

            <!-- Payment Details -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8 text-left">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Payment Details</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Transaction Reference:</span>
                        <span class="text-gray-900 dark:text-white font-mono">{{ $transaction_ref }}</span>
                    </div>
                    
                    @if(session('voucher_code'))
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Voucher Code:</span>
                        <span class="text-gray-900 dark:text-white font-mono font-bold">{{ session('voucher_code') }}</span>
                    </div>
                    @endif
                    
                    @if(session('plan'))
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Plan:</span>
                        <span class="text-gray-900 dark:text-white">{{ session('plan')['name'] }}</span>
                    </div>
                    @endif
                    
                    @if(session('amount'))
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Amount Paid:</span>
                        <span class="text-gray-900 dark:text-white font-bold">KSH {{ number_format(session('amount')) }}</span>
                    </div>
                    @endif
                    
                    @if(session('phone'))
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Phone Number:</span>
                        <span class="text-gray-900 dark:text-white">{{ session('phone') }}</span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Date:</span>
                        <span class="text-gray-900 dark:text-white">{{ now()->format('M j, Y \a\t H:i') }}</span>
                    </div>
                </div>
            </div>

            @if(session('voucher_code'))
            <!-- Voucher Code Highlight -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg p-6 mb-8 text-white">
                <h3 class="text-lg font-semibold mb-2">Your Internet Voucher</h3>
                <div class="text-3xl font-mono font-bold tracking-wider mb-2">{{ session('voucher_code') }}</div>
                <p class="text-blue-100 text-sm">Use this code to connect to the internet</p>
            </div>

            <!-- Instructions -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-6 mb-8 text-left">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-3">How to Use Your Voucher</h3>
                <ol class="space-y-2 text-blue-800 dark:text-blue-200">
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">1</span>
                        Connect to the NetRator WiFi network
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">2</span>
                        Open your web browser and navigate to any website
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">3</span>
                        Enter your voucher code when prompted
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">4</span>
                        Enjoy fast, reliable internet access!
                    </li>
                </ol>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('plans') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                    Buy Another Plan
                </a>
                
                <a href="{{ route('portal') }}" class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-semibold rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Go to Portal
                </a>
            </div>
        </div>

        <!-- Print/Save Option -->
        <div class="text-center mt-8">
            <button onclick="window.print()" class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"/>
                </svg>
                Print Receipt
            </button>
        </div>
    </div>
</div>
@endsection
