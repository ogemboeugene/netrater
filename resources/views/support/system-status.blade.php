@extends('layouts.app')

@section('title', 'System Status - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">System Status</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Real-time status of our network and services
                </p>
            </div>
        </div>
    </div>

    <!-- Overall Status -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-flex items-center bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-6 py-3 rounded-full text-lg font-semibold mb-4">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    All Systems Operational
                </div>
                <p class="text-slate-600 dark:text-slate-300 text-lg">All NetRator services are running normally</p>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Last updated: December 15, 2024 at 14:30 EAT</p>
            </div>

            <!-- Service Status Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <!-- Network Infrastructure -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Network Infrastructure</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Core Network</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Fiber Backbone</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">WiFi Access Points</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            Uptime: <span class="font-medium text-slate-700 dark:text-slate-300">99.98%</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Portal -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Customer Portal</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Website</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">User Dashboard</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Mobile App</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            Response Time: <span class="font-medium text-slate-700 dark:text-slate-300">147ms</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Systems -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Payment Systems</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">M-Pesa Gateway</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Bank Transfers</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Voucher System</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            Success Rate: <span class="font-medium text-slate-700 dark:text-slate-300">99.95%</span>
                        </div>
                    </div>
                </div>

                <!-- Support Services -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Support Services</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Live Chat</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Phone Support</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Email System</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            Avg Response: <span class="font-medium text-slate-700 dark:text-slate-300">1.2 min</span>
                        </div>
                    </div>
                </div>

                <!-- API Services -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">API Services</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Authentication API</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Billing API</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Monitoring API</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            API Latency: <span class="font-medium text-slate-700 dark:text-slate-300">89ms</span>
                        </div>
                    </div>
                </div>

                <!-- Regional Coverage -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Regional Coverage</h3>
                        <div class="flex items-center text-green-600 dark:text-green-400">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm font-medium">Operational</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Nairobi Region</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Central Kenya</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 dark:text-slate-300">Western Region</span>
                            <span class="text-green-600 dark:text-green-400 text-sm">● Online</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-600">
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            Coverage: <span class="font-medium text-slate-700 dark:text-slate-300">15 Counties</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Incidents -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Recent Incidents</h2>
            
            <div class="space-y-6">
                <!-- No Recent Incidents -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="flex items-center justify-center mb-4">
                        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">No Recent Incidents</h3>
                    <p class="text-slate-600 dark:text-slate-300">All systems have been running smoothly. No service disruptions in the past 30 days.</p>
                </div>

                <!-- Historical Incident Example (commented for reference) -->
                <!--
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                                    Scheduled Maintenance - Nairobi Region
                                </h3>
                                <p class="text-slate-600 dark:text-slate-300 mb-2">
                                    Brief service interruption for infrastructure upgrades in the Nairobi region.
                                </p>
                                <div class="text-sm text-slate-500 dark:text-slate-400">
                                    <span class="font-medium">Resolved:</span> December 10, 2024 at 03:30 EAT
                                </div>
                            </div>
                        </div>
                        <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs font-medium px-2 py-1 rounded">
                            Maintenance
                        </span>
                    </div>
                </div>
                -->
            </div>
        </div>
    </div>

    <!-- Scheduled Maintenance -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Scheduled Maintenance</h2>
            
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-700">
                <div class="text-center">
                    <svg class="w-12 h-12 text-slate-400 dark:text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">No Scheduled Maintenance</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        There is no scheduled maintenance planned at this time. We'll notify customers at least 24 hours in advance of any planned maintenance.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Performance Metrics</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">99.98%</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">Network Uptime</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Last 30 days</div>
                </div>
                
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">1.2m</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">Active Connections</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Real-time</div>
                </div>
                
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-3xl font-bold text-purple-600 dark:text-purple-400 mb-2">147ms</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">Avg Response Time</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Last 24 hours</div>
                </div>
                
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600 text-center">
                    <div class="text-3xl font-bold text-orange-600 dark:text-orange-400 mb-2">99.95%</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">Payment Success</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Last 7 days</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscribe to Updates -->
    <div class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Stay Updated</h2>
            <p class="text-slate-600 dark:text-slate-300 mb-8">
                Subscribe to receive notifications about system status updates and scheduled maintenance.
            </p>
            
            <form class="max-w-md mx-auto flex gap-3" action="#" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Enter your email" required
                    class="flex-1 px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 whitespace-nowrap">
                    Subscribe
                </button>
            </form>
            
            <div class="mt-6 text-sm text-slate-500 dark:text-slate-400">
                You can also follow us on social media for real-time updates
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh page every 5 minutes to keep status current
setTimeout(function() {
    location.reload();
}, 300000);
</script>
@endsection
