@extends('layouts.app')

@section('title', 'Partners - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Our Partners</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Working together to connect Kenya and beyond
                </p>
            </div>
        </div>
    </div>

    <!-- Partnership Types -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Partnership Opportunities</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Multiple ways to collaborate with NetRator</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Infrastructure Partners</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Collaborate on network infrastructure, tower sharing, and fiber backbone development across Kenya.
                    </p>
                    <ul class="text-left text-slate-600 dark:text-slate-300 space-y-2">
                        <li>• Tower and site sharing agreements</li>
                        <li>• Fiber optic network partnerships</li>
                        <li>• Equipment procurement collaborations</li>
                        <li>• Technical expertise exchange</li>
                    </ul>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Channel Partners</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Join our reseller network and offer NetRator services to your customers with attractive margins.
                    </p>
                    <ul class="text-left text-slate-600 dark:text-slate-300 space-y-2">
                        <li>• Authorized reseller programs</li>
                        <li>• Sales training and support</li>
                        <li>• Marketing co-op opportunities</li>
                        <li>• Competitive commission structures</li>
                    </ul>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Technology Partners</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Integrate cutting-edge solutions and develop innovative products together.
                    </p>
                    <ul class="text-left text-slate-600 dark:text-slate-300 space-y-2">
                        <li>• API integration partnerships</li>
                        <li>• Software development collaborations</li>
                        <li>• IoT and smart device integration</li>
                        <li>• Joint innovation projects</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Partners -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Trusted Partners</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Companies we work with to deliver excellence</p>
            </div>
            
            <!-- Partner Categories -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Telecommunications</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Safaricom PLC</span>
                            <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Airtel Kenya</span>
                            <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Telkom Kenya</span>
                            <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded">Active</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Technology Providers</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Cisco Systems</span>
                            <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">Equipment</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Huawei Technologies</span>
                            <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">Infrastructure</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Ubiquiti Networks</span>
                            <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">Wireless</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Financial Services</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">M-Pesa</span>
                            <span class="text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-2 py-1 rounded">Payments</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">Equity Bank</span>
                            <span class="text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-2 py-1 rounded">Banking</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-600 rounded-lg">
                            <span class="text-slate-700 dark:text-slate-300">KCB Bank</span>
                            <span class="text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-2 py-1 rounded">Banking</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partner Logos Placeholder -->
            <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-8">
                <h3 class="text-center text-lg font-semibold text-slate-900 dark:text-white mb-6">Trusted by Leading Organizations</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 items-center opacity-60">
                    <!-- Placeholder for partner logos -->
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="w-20 h-12 bg-slate-200 dark:bg-slate-600 rounded mx-auto flex items-center justify-center">
                            <span class="text-xs text-slate-500 dark:text-slate-400">Logo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Partnership Benefits -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Why Partner with NetRator?</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">The advantages of collaboration</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-indigo-100 dark:bg-indigo-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Market Growth</h3>
                            <p class="text-slate-600 dark:text-slate-300">Access to Kenya's rapidly expanding digital market with over 50 million potential customers.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-green-100 dark:bg-green-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Proven Track Record</h3>
                            <p class="text-slate-600 dark:text-slate-300">Partner with a company that has successfully served thousands of customers across multiple counties.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Technical Excellence</h3>
                            <p class="text-slate-600 dark:text-slate-300">Leverage our advanced billing platform, network management systems, and technical expertise.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-orange-100 dark:bg-orange-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Support & Training</h3>
                            <p class="text-slate-600 dark:text-slate-300">Comprehensive training programs, ongoing support, and dedicated partner managers.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-red-100 dark:bg-red-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Revenue Opportunities</h3>
                            <p class="text-slate-600 dark:text-slate-300">Multiple revenue streams through commissions, referrals, and joint business ventures.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="bg-teal-100 dark:bg-teal-900 p-3 rounded-lg mr-4">
                            <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Innovation Pipeline</h3>
                            <p class="text-slate-600 dark:text-slate-300">Early access to new products, services, and technologies in development.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-4">Ready to Partner with NetRator?</h2>
            <p class="text-xl text-indigo-100 mb-8">
                Let's explore how we can work together to expand internet access across Kenya.
            </p>
            <div class="space-x-4">
                <a href="mailto:partnerships@netratorke.com" class="bg-white text-indigo-600 hover:bg-indigo-50 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Get in Touch
                </a>
                <a href="{{ route('company.contact') }}" class="border border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
