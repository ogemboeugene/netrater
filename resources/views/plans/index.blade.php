@extends('layouts.app')

@section('title', 'Plans')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Internet Plans</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Choose the perfect plan for your internet needs
            </p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Filter by:</label>
                <select class="form-select text-sm border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800">
                    <option>All Plans</option>
                    <option>Hourly</option>
                    <option>Daily</option>
                    <option>Weekly</option>
                    <option>Monthly</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Featured Plans -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-teal-600 rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-8">
            <h2 class="text-xl font-bold text-white mb-4">🔥 Popular Plans</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Basic Plan -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">Basic</h3>
                        <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full">Most Popular</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">$5<span class="text-lg font-normal">/day</span></div>
                    <p class="text-blue-100 text-sm mb-4">Perfect for casual browsing</p>
                    <ul class="space-y-2 text-blue-100 text-sm mb-6">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            5 Mbps Speed
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            2GB Data Limit
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            24 Hours Access
                        </li>
                    </ul>
                    <button class="w-full bg-white text-blue-600 font-medium py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                        Select Plan
                    </button>
                </div>

                <!-- Premium Plan -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20 relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                        <span class="bg-gradient-to-r from-orange-400 to-pink-400 text-white text-xs px-3 py-1 rounded-full font-medium">Best Value</span>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">Premium</h3>
                        <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full">Recommended</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">$15<span class="text-lg font-normal">/week</span></div>
                    <p class="text-blue-100 text-sm mb-4">Ideal for work and streaming</p>
                    <ul class="space-y-2 text-blue-100 text-sm mb-6">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            25 Mbps Speed
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            25GB Data Limit
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            7 Days Access
                        </li>
                    </ul>
                    <button class="w-full bg-white text-blue-600 font-medium py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                        Select Plan
                    </button>
                </div>

                <!-- Enterprise Plan -->
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">Enterprise</h3>
                        <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full">Unlimited</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">$50<span class="text-lg font-normal">/month</span></div>
                    <p class="text-blue-100 text-sm mb-4">For businesses and heavy users</p>
                    <ul class="space-y-2 text-blue-100 text-sm mb-6">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            100 Mbps Speed
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Unlimited Data
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            30 Days Access
                        </li>
                    </ul>
                    <button class="w-full bg-white text-blue-600 font-medium py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                        Select Plan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- All Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($plans ?? [] as $plan)
        <div class="plan-card group">
            <!-- Plan Header -->
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $plan->name }}</h3>
                @if($plan->is_featured)
                <span class="bg-gradient-to-r from-blue-500 to-teal-500 text-white text-xs px-2 py-1 rounded-full">Featured</span>
                @endif
            </div>

            <!-- Pricing -->
            <div class="mb-4">
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    ${{ $plan->price }}
                    <span class="text-lg font-normal text-slate-500 dark:text-slate-400">
                        /{{ $plan->duration_type }}
                    </span>
                </div>
                @if($plan->original_price && $plan->original_price > $plan->price)
                <div class="text-sm text-slate-500 dark:text-slate-400 line-through">
                    ${{ $plan->original_price }}
                </div>
                @endif
            </div>

            <!-- Plan Description -->
            <p class="text-slate-600 dark:text-slate-400 text-sm mb-6">{{ $plan->description }}</p>

            <!-- Features -->
            <div class="space-y-3 mb-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Speed</span>
                    <span class="text-sm font-medium text-slate-900 dark:text-white">{{ $plan->speed_limit }}Mbps</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Data Limit</span>
                    <span class="text-sm font-medium text-slate-900 dark:text-white">
                        {{ $plan->data_limit ? $plan->data_limit . 'GB' : 'Unlimited' }}
                    </span>
                </div>
                
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Duration</span>
                    <span class="text-sm font-medium text-slate-900 dark:text-white">{{ $plan->duration_value }} {{ $plan->duration_type }}</span>
                </div>
                
                @if($plan->time_limit)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Time Limit</span>
                    <span class="text-sm font-medium text-slate-900 dark:text-white">{{ $plan->time_limit }}h</span>
                </div>
                @endif
            </div>

            <!-- Plan Status -->
            <div class="flex items-center justify-between mb-6">
                <span class="text-sm text-slate-600 dark:text-slate-400">Status</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $plan->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                    {{ $plan->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <!-- Action Button -->
            @if($plan->is_active)
            <button 
                onclick="selectPlan('{{ $plan->id }}')" 
                class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white font-medium py-3 px-4 rounded-lg hover:from-blue-700 hover:to-teal-700 transition-all duration-200 shadow-lg hover:shadow-xl group-hover:scale-105 transform"
            >
                Select This Plan
            </button>
            @else
            <button 
                disabled 
                class="w-full bg-slate-300 dark:bg-slate-600 text-slate-500 dark:text-slate-400 font-medium py-3 px-4 rounded-lg cursor-not-allowed"
            >
                Unavailable
            </button>
            @endif
        </div>
        @endforeach

        <!-- Add more sample plans if none exist -->
        @if(count($plans ?? []) === 0)
            @for($i = 1; $i <= 8; $i++)
            <div class="plan-card group">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">{{ ['Starter', 'Basic', 'Standard', 'Premium', 'Pro', 'Business', 'Enterprise', 'Ultimate'][($i-1) % 8] }}</h3>
                    @if($i % 3 === 0)
                    <span class="bg-gradient-to-r from-blue-500 to-teal-500 text-white text-xs px-2 py-1 rounded-full">Featured</span>
                    @endif
                </div>

                <div class="mb-4">
                    <div class="text-3xl font-bold text-slate-900 dark:text-white">
                        ${{ [2, 5, 10, 15, 25, 35, 50, 75][$i-1] }}
                        <span class="text-lg font-normal text-slate-500 dark:text-slate-400">
                            /{{ ['hour', 'day', 'day', 'week', 'week', 'month', 'month', 'month'][$i-1] }}
                        </span>
                    </div>
                </div>

                <p class="text-slate-600 dark:text-slate-400 text-sm mb-6">Perfect for {{ ['casual browsing', 'daily use', 'regular users', 'heavy users', 'professionals', 'small business', 'large business', 'enterprise needs'][$i-1] }}</p>

                <div class="space-y-3 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600 dark:text-slate-400">Speed</span>
                        <span class="text-sm font-medium text-slate-900 dark:text-white">{{ [2, 5, 10, 25, 50, 75, 100, 200][$i-1] }}Mbps</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600 dark:text-slate-400">Data Limit</span>
                        <span class="text-sm font-medium text-slate-900 dark:text-white">
                            {{ $i > 6 ? 'Unlimited' : [1, 2, 5, 10, 25, 50][$i-1] . 'GB' }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600 dark:text-slate-400">Duration</span>
                        <span class="text-sm font-medium text-slate-900 dark:text-white">{{ [1, 1, 1, 7, 7, 30, 30, 30][$i-1] }} {{ ['hour', 'day', 'day', 'days', 'days', 'days', 'days', 'days'][$i-1] }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Status</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                        Active
                    </span>
                </div>

                <button 
                    onclick="selectPlan('plan-{{ $i }}')" 
                    class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white font-medium py-3 px-4 rounded-lg hover:from-blue-700 hover:to-teal-700 transition-all duration-200 shadow-lg hover:shadow-xl group-hover:scale-105 transform"
                >
                    Select This Plan
                </button>
            </div>
            @endfor
        @endif
    </div>

    <!-- Compare Plans Section -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Compare Plans</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                Select up to 3 plans to compare their features side by side
            </p>
        </div>
        <div class="p-6">
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-2">No Plans Selected</h3>
                <p class="text-slate-600 dark:text-slate-400">
                    Click on plans above to add them to comparison
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Plan Selection Modal -->
<div x-data="{ open: false, selectedPlan: null }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-slate-500 bg-opacity-75"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-800 shadow-xl rounded-xl">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-2">Confirm Plan Selection</h3>
                <p class="text-slate-600 dark:text-slate-400 mb-6">
                    You are about to purchase the selected plan. Please confirm to proceed to payment.
                </p>
                <div class="flex space-x-3">
                    <button @click="open = false" class="flex-1 bg-slate-200 dark:bg-slate-600 text-slate-800 dark:text-slate-200 font-medium py-2 px-4 rounded-lg hover:bg-slate-300 dark:hover:bg-slate-500 transition-colors duration-200">
                        Cancel
                    </button>
                    <button onclick="proceedToPayment()" class="flex-1 bg-gradient-to-r from-blue-600 to-teal-600 text-white font-medium py-2 px-4 rounded-lg hover:from-blue-700 hover:to-teal-700 transition-colors duration-200">
                        Proceed to Payment
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectPlan(planId) {
        // Show confirmation modal
        const modal = document.querySelector('[x-data*="open: false"]');
        if (modal) {
            modal.__x.$data.open = true;
            modal.__x.$data.selectedPlan = planId;
        }
    }

    function proceedToPayment() {
        // Redirect to payment page or handle payment flow
        window.location.href = `/plans/checkout?plan=${selectedPlan}`;
    }
</script>

<style>
    .plan-card {
        @apply bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-xl transition-all duration-200 hover:-translate-y-1;
    }
</style>
@endsection
