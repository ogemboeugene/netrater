@extends('layouts.app')

@section('title', 'Select Plan - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Complete Your Purchase</h1>
            <p class="text-gray-600 dark:text-gray-400">You're just one step away from fast internet access</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Selected Plan Summary -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Plan Summary</h2>
                
                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $selectedPlan['name'] }}</h3>
                        @if($selectedPlan['popular'] ?? false)
                            <span class="bg-gradient-to-r from-blue-500 to-purple-600 text-white text-xs px-2 py-1 rounded-full">Popular</span>
                        @endif
                    </div>
                    
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">{{ $selectedPlan['description'] }}</p>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Duration:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $selectedPlan['duration'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Speed:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $selectedPlan['speed'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Data Limit:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $selectedPlan['data_limit'] }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-2 mt-2">
                            <span class="text-gray-600 dark:text-gray-400">Total Amount:</span>
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">KSH {{ number_format($selectedPlan['price']) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Included Features:</h4>
                    <ul class="space-y-1">
                        @foreach($selectedPlan['features'] as $feature)
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Payment Method</h2>
                
                <form method="POST" action="{{ route('plans.purchase') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $selectedPlan['id'] }}">
                    
                    <!-- Payment Methods -->
                    <div class="space-y-3">
                        <div class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <input type="radio" name="payment_method" value="mpesa" id="mpesa" class="text-blue-600 focus:ring-blue-500" checked>
                            <label for="mpesa" class="ml-3 flex-1 cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">M-Pesa</span>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Pay with mobile money</p>
                                    </div>
                                    <div class="text-green-600 font-bold text-lg">M</div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <input type="radio" name="payment_method" value="card" id="card" class="text-blue-600 focus:ring-blue-500">
                            <label for="card" class="ml-3 flex-1 cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">Credit/Debit Card</span>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Visa, Mastercard, etc.</p>
                                    </div>
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 4h8v2H6V8zm0 4h4v2H6v-2z"/>
                                    </svg>
                                </div>
                            </label>
                        </div>
                        
                        <div class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <input type="radio" name="payment_method" value="cash" id="cash" class="text-blue-600 focus:ring-blue-500">
                            <label for="cash" class="ml-3 flex-1 cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">Cash Payment</span>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Pay at our office</p>
                                    </div>
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 5a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- M-Pesa Phone Number (shown when M-Pesa is selected) -->
                    <div id="mpesa-fields" class="space-y-4">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                M-Pesa Phone Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="phone" id="phone" 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200"
                                   placeholder="e.g., 254712345678"
                                   value="{{ old('phone') }}">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start">
                        <input type="checkbox" name="terms" id="terms" required class="mt-1 text-blue-600 focus:ring-blue-500">
                        <label for="terms" class="ml-3 text-sm text-gray-600 dark:text-gray-400">
                            I agree to the <a href="{{ route('terms') }}" class="text-blue-600 hover:text-blue-500" target="_blank">Terms of Service</a> 
                            and <a href="{{ route('privacy') }}" class="text-blue-600 hover:text-blue-500" target="_blank">Privacy Policy</a>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Complete Purchase - KSH {{ number_format($selectedPlan['price']) }}
                    </button>
                </form>

                <!-- Security Notice -->
                <div class="mt-6 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Your payment is secured with industry-standard encryption</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Plans -->
        <div class="text-center mt-8">
            <a href="{{ route('plans') }}" class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11l3.707-3.707a1 1 0 011.414 1.414L5.414 11l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Back to Plans
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const mpesaFields = document.getElementById('mpesa-fields');
    const phoneInput = document.getElementById('phone');
    
    function toggleMpesaFields() {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
        if (selectedMethod === 'mpesa') {
            mpesaFields.style.display = 'block';
            phoneInput.required = true;
        } else {
            mpesaFields.style.display = 'none';
            phoneInput.required = false;
        }
    }
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', toggleMpesaFields);
    });
    
    // Initial call
    toggleMpesaFields();
});
</script>
@endsection
