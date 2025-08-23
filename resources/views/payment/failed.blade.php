@extends('layouts.app')

@section('title', 'Payment Failed - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-50 via-white to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 text-center">
            <!-- Failed Icon -->
            <div class="mx-auto w-20 h-20 bg-gradient-to-r from-red-500 to-pink-600 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </div>

            <!-- Failed Message -->
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Payment Failed</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-8">We couldn't process your payment. Please try again or use a different payment method.</p>

            <!-- Error Details -->
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-6 mb-8 text-left">
                <h2 class="text-lg font-semibold text-red-900 dark:text-red-100 mb-4">What happened?</h2>
                
                <div class="space-y-3 text-red-800 dark:text-red-200">
                    <div class="flex justify-between">
                        <span>Transaction Reference:</span>
                        <span class="font-mono">{{ $transaction_ref }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Date:</span>
                        <span>{{ now()->format('M j, Y \a\t H:i') }}</span>
                    </div>
                </div>

                <div class="mt-4 p-4 bg-red-100 dark:bg-red-800/30 rounded border-l-4 border-red-500">
                    <p class="text-red-800 dark:text-red-200 text-sm">
                        <strong>Possible reasons:</strong><br>
                        • Insufficient funds in your account<br>
                        • Network connectivity issues<br>
                        • Payment method temporarily unavailable<br>
                        • Transaction timeout
                    </p>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-6 mb-8 text-left">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-3">What can you do?</h3>
                <ul class="space-y-2 text-blue-800 dark:text-blue-200">
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">1</span>
                        Check your account balance and try again
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">2</span>
                        Try a different payment method
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">3</span>
                        Wait a few minutes and retry the payment
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-3 mt-0.5">4</span>
                        Contact our support team if the problem persists
                    </li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('plans') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                    </svg>
                    Try Again
                </a>
                
                <a href="{{ route('support.portal') }}" class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-semibold rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-2 0c0 .993-.241 1.929-.668 2.754l-1.524-1.525a3.997 3.997 0 00.078-2.183l1.562-1.562C15.802 8.249 16 9.1 16 10zm-5.165 3.913l1.58 1.58A5.98 5.98 0 0110 16a5.976 5.976 0 01-2.516-.552l1.562-1.562a4.006 4.006 0 001.789.027zm-4.677-2.796a4.002 4.002 0 01-.041-2.08l-1.51-1.51a5.986 5.986 0 00-.394 2.453 6.01 6.01 0 00.617 2.637l1.328-1.5zm6.928-0.997l1.524 1.525a5.987 5.987 0 00.668-2.754c0-.9-.198-1.751-.552-2.516l-1.562 1.562a3.997 3.997 0 01-.078 2.183zM10 8a2 2 0 100 4 2 2 0 000-4z" clip-rule="evenodd"/>
                    </svg>
                    Get Help
                </a>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="text-center mt-8">
            <p class="text-gray-600 dark:text-gray-400 mb-4">Need immediate assistance?</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+254700123456" class="inline-flex items-center text-blue-600 hover:text-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                    Call: +254 700 123 456
                </a>
                
                <a href="mailto:support@netrater.com" class="inline-flex items-center text-blue-600 hover:text-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    Email: support@netrater.com
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
