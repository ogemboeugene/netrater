<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>WiFi Portal - NetRator</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-blue-600 via-blue-700 to-teal-600 flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.07 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Welcome to WiFi</h1>
                <p class="text-gray-600">Connect to high-speed internet</p>
            </div>

            <!-- Connection Status -->
            <div class="mb-6 p-4 bg-blue-50 rounded-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-gray-700">WiFi Connected</span>
                    </div>
                    <div class="text-sm text-gray-500">
                        Signal: <span class="font-medium">Excellent</span>
                    </div>
                </div>
            </div>

            <!-- Quick Connect Options -->
            <div class="space-y-4 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Choose Your Plan</h3>
                
                <!-- Basic Plan -->
                <div class="border border-gray-200 rounded-xl p-4 hover:border-blue-500 hover:shadow-md transition-all cursor-pointer">
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="font-semibold text-gray-800">1 Hour Access</h4>
                            <p class="text-sm text-gray-600">5 Mbps • 1GB Data</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold text-blue-600">$2</div>
                            <button class="text-sm bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition-colors">
                                Select
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="border-2 border-blue-500 rounded-xl p-4 bg-blue-50 relative">
                    <div class="absolute -top-3 left-4 bg-blue-500 text-white text-xs px-3 py-1 rounded-full">
                        Popular
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="font-semibold text-gray-800">24 Hours Access</h4>
                            <p class="text-sm text-gray-600">25 Mbps • 10GB Data</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold text-blue-600">$10</div>
                            <button class="text-sm bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition-colors">
                                Select
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Weekly Plan -->
                <div class="border border-gray-200 rounded-xl p-4 hover:border-blue-500 hover:shadow-md transition-all cursor-pointer">
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="font-semibold text-gray-800">7 Days Access</h4>
                            <p class="text-sm text-gray-600">50 Mbps • 50GB Data</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold text-blue-600">$35</div>
                            <button class="text-sm bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition-colors">
                                Select
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Payment Methods</h4>
                <div class="flex space-x-3">
                    <div class="flex-1 p-3 border border-gray-200 rounded-lg flex items-center justify-center hover:border-blue-500 transition-colors cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">M-Pesa</span>
                    </div>
                    <div class="flex-1 p-3 border border-gray-200 rounded-lg flex items-center justify-center hover:border-blue-500 transition-colors cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">Card</span>
                    </div>
                    <div class="flex-1 p-3 border border-gray-200 rounded-lg flex items-center justify-center hover:border-blue-500 transition-colors cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">Voucher</span>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="text-center">
                <p class="text-xs text-gray-500 mb-4">
                    By connecting, you agree to our 
                    <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and 
                    <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
                </p>
                
                <!-- Free Access Button -->
                <button class="w-full bg-gray-200 text-gray-700 py-3 rounded-xl font-medium hover:bg-gray-300 transition-colors mb-3">
                    Connect with Free 15 Minutes
                </button>
                
                <!-- Admin Link -->
                <a href="/admin/login" class="text-sm text-gray-500 hover:text-gray-700">
                    Administrator Access
                </a>
            </div>
        </div>
    </div>
</body>
</html>
