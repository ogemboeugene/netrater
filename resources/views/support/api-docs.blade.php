@extends('layouts.app')

@section('title', 'API Documentation - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">API Documentation</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Integrate with NetRator's powerful APIs to build amazing applications
                </p>
            </div>
        </div>
    </div>

    <!-- Getting Started -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Getting Started</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Everything you need to start using our APIs</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Authentication -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4 text-center">1. Get API Key</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-center mb-6">
                        Register for a developer account and obtain your API credentials.
                    </p>
                    <div class="text-center">
                        <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200 inline-block">
                            Get API Key
                        </a>
                    </div>
                </div>

                <!-- Documentation -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4 text-center">2. Read Docs</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-center mb-6">
                        Explore our comprehensive API documentation and examples.
                    </p>
                    <div class="text-center">
                        <a href="#api-reference" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200 inline-block">
                            View Docs
                        </a>
                    </div>
                </div>

                <!-- Testing -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4 text-center">3. Start Testing</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-center mb-6">
                        Use our sandbox environment to test your integration.
                    </p>
                    <div class="text-center">
                        <a href="#" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200 inline-block">
                            Try API
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Base URL & Authentication -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Base URL -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Base URL</h3>
                    <div class="bg-slate-50 dark:bg-slate-600 p-4 rounded-lg">
                        <code class="text-slate-800 dark:text-slate-200 text-sm">
                            https://api.netratorke.com/v1
                        </code>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mt-4 text-sm">
                        All API requests should be made to this base URL with the appropriate endpoint path.
                    </p>
                </div>

                <!-- Authentication -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Authentication</h3>
                    <div class="bg-slate-50 dark:bg-slate-600 p-4 rounded-lg">
                        <code class="text-slate-800 dark:text-slate-200 text-sm">
                            Authorization: Bearer YOUR_API_KEY
                        </code>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mt-4 text-sm">
                        Include your API key in the Authorization header with Bearer token authentication.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- API Reference -->
    <div id="api-reference" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-12 text-center">API Reference</h2>
            
            <!-- Users API -->
            <div class="mb-12">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="p-6 border-b border-slate-200 dark:border-slate-600">
                        <h3 class="text-2xl font-semibold text-slate-900 dark:text-white mb-2">Users API</h3>
                        <p class="text-slate-600 dark:text-slate-300">Manage user accounts and profiles</p>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Get User -->
                        <div class="border border-slate-200 dark:border-slate-600 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-lg text-sm font-medium mr-3">GET</span>
                                <code class="text-slate-800 dark:text-slate-200">/users/{id}</code>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">Retrieve user information by ID</p>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Parameters</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <code class="text-slate-800 dark:text-slate-200">id (required): User ID</code>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Response</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "id": 123,
  "name": "John Doe",
  "email": "john@example.com",
  "plan": "premium",
  "status": "active"
}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Create User -->
                        <div class="border border-slate-200 dark:border-slate-600 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-lg text-sm font-medium mr-3">POST</span>
                                <code class="text-slate-800 dark:text-slate-200">/users</code>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">Create a new user account</p>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Request Body</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "name": "Jane Smith",
  "email": "jane@example.com",
  "phone": "+254700123456",
  "plan_id": 2
}</pre>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Response</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "id": 124,
  "name": "Jane Smith",
  "email": "jane@example.com",
  "status": "active",
  "created_at": "2024-12-15T10:30:00Z"
}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plans API -->
            <div class="mb-12">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="p-6 border-b border-slate-200 dark:border-slate-600">
                        <h3 class="text-2xl font-semibold text-slate-900 dark:text-white mb-2">Plans API</h3>
                        <p class="text-slate-600 dark:text-slate-300">Retrieve available internet plans</p>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- List Plans -->
                        <div class="border border-slate-200 dark:border-slate-600 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-lg text-sm font-medium mr-3">GET</span>
                                <code class="text-slate-800 dark:text-slate-200">/plans</code>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">Get all available internet plans</p>
                            
                            <div>
                                <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Response</h5>
                                <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                    <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "plans": [
    {
      "id": 1,
      "name": "1 Hour",
      "duration": "1 hour",
      "price": 50,
      "currency": "KSH",
      "data_limit": "Unlimited"
    },
    {
      "id": 2,
      "name": "Daily",
      "duration": "24 hours",
      "price": 100,
      "currency": "KSH",
      "data_limit": "Unlimited"
    }
  ]
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payments API -->
            <div class="mb-12">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="p-6 border-b border-slate-200 dark:border-slate-600">
                        <h3 class="text-2xl font-semibold text-slate-900 dark:text-white mb-2">Payments API</h3>
                        <p class="text-slate-600 dark:text-slate-300">Process payments and manage transactions</p>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Initiate Payment -->
                        <div class="border border-slate-200 dark:border-slate-600 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-lg text-sm font-medium mr-3">POST</span>
                                <code class="text-slate-800 dark:text-slate-200">/payments/initiate</code>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">Initiate a new payment transaction</p>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Request Body</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "user_id": 123,
  "plan_id": 2,
  "payment_method": "mpesa",
  "phone_number": "+254700123456",
  "amount": 100
}</pre>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Response</h5>
                                    <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                        <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "transaction_id": "txn_abc123",
  "status": "pending",
  "checkout_url": "https://checkout.mpesa.com/...",
  "expires_at": "2024-12-15T11:00:00Z"
}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Check Payment Status -->
                        <div class="border border-slate-200 dark:border-slate-600 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-lg text-sm font-medium mr-3">GET</span>
                                <code class="text-slate-800 dark:text-slate-200">/payments/{transaction_id}/status</code>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">Check the status of a payment transaction</p>
                            
                            <div>
                                <h5 class="font-semibold text-slate-900 dark:text-white mb-2">Response</h5>
                                <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded text-sm">
                                    <pre class="text-slate-800 dark:text-slate-200 overflow-x-auto">{
  "transaction_id": "txn_abc123",
  "status": "completed",
  "amount": 100,
  "currency": "KSH",
  "completed_at": "2024-12-15T10:45:00Z"
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SDKs and Libraries -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">SDKs & Libraries</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Official libraries to get you started quickly</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-4xl mb-4">🐍</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Python</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">pip install netrater-python</p>
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        View on GitHub →
                    </a>
                </div>

                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-4xl mb-4">📱</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">JavaScript</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">npm install netrater-js</p>
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        View on GitHub →
                    </a>
                </div>

                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-4xl mb-4">🐘</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">PHP</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">composer require netrater/php-sdk</p>
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        View on GitHub →
                    </a>
                </div>

                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-4xl mb-4">☕</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Java</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Maven/Gradle available</p>
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        View on GitHub →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Support & Community -->
    <div class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Need Help?</h2>
            <p class="text-xl text-slate-600 dark:text-slate-300 mb-8">
                Get support from our developer community and technical team
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Developer Support</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-sm mb-3">Get help with API integration</p>
                    <a href="mailto:developers@netratorke.com" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        Contact Support
                    </a>
                </div>

                <div>
                    <div class="bg-green-100 dark:bg-green-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Community Forum</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-sm mb-3">Connect with other developers</p>
                    <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        Join Discussion
                    </a>
                </div>

                <div>
                    <div class="bg-purple-100 dark:bg-purple-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">API Status</h3>
                    <p class="text-slate-600 dark:text-slate-300 text-sm mb-3">Check real-time API status</p>
                    <a href="{{ route('support.system-status') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                        View Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
