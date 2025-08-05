@extends('layouts.app')

@section('title', 'Network Status - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800">
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-4">
                Network <span class="bg-gradient-to-r from-blue-600 to-teal-600 bg-clip-text text-transparent">Status</span>
            </h1>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Real-time status of our WiFi network infrastructure
            </p>
        </div>

        <!-- Overall Status -->
        <div class="max-w-4xl mx-auto mb-12">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-20 h-20 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">All Systems Operational</h2>
                    <p class="text-slate-600 dark:text-slate-400">All services are running normally</p>
                    <p class="text-sm text-slate-500 dark:text-slate-500 mt-2">Last updated: <span id="last-updated"></span></p>
                </div>
            </div>
        </div>

        <!-- Service Status -->
        <div class="max-w-6xl mx-auto mb-12">
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 text-center">Service Status</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Internet Gateway -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Internet Gateway</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Primary internet connection</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Uptime</span>
                            <span class="font-medium text-slate-900 dark:text-white">99.9%</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Latency</span>
                            <span class="font-medium text-slate-900 dark:text-white">12ms</span>
                        </div>
                    </div>
                </div>

                <!-- Authentication System -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Authentication</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">User login & registration</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Response Time</span>
                            <span class="font-medium text-slate-900 dark:text-white">85ms</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Success Rate</span>
                            <span class="font-medium text-slate-900 dark:text-white">99.8%</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Processing -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Payment System</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Payment processing</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Processing Time</span>
                            <span class="font-medium text-slate-900 dark:text-white">1.2s</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Success Rate</span>
                            <span class="font-medium text-slate-900 dark:text-white">99.5%</span>
                        </div>
                    </div>
                </div>

                <!-- WiFi Access Points -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">WiFi Access Points</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Wireless network coverage</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Active APs</span>
                            <span class="font-medium text-slate-900 dark:text-white">8/8</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Coverage</span>
                            <span class="font-medium text-slate-900 dark:text-white">100%</span>
                        </div>
                    </div>
                </div>

                <!-- Database -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Database</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Data storage & retrieval</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Query Time</span>
                            <span class="font-medium text-slate-900 dark:text-white">15ms</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Connections</span>
                            <span class="font-medium text-slate-900 dark:text-white">45/100</span>
                        </div>
                    </div>
                </div>

                <!-- Monitoring -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Monitoring</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">System health monitoring</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Operational
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Data Collection</span>
                            <span class="font-medium text-slate-900 dark:text-white">Active</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600 dark:text-slate-400">Alerts</span>
                            <span class="font-medium text-slate-900 dark:text-white">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="max-w-4xl mx-auto mb-12">
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 text-center">Performance Metrics</h3>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">156</div>
                        <div class="text-sm text-slate-600 dark:text-slate-400">Active Users</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-teal-600 dark:text-teal-400 mb-2">1.2TB</div>
                        <div class="text-sm text-slate-600 dark:text-slate-400">Data Transferred Today</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-600 dark:text-orange-400 mb-2">99.9%</div>
                        <div class="text-sm text-slate-600 dark:text-slate-400">Uptime This Month</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">45ms</div>
                        <div class="text-sm text-slate-600 dark:text-slate-400">Average Response Time</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status History -->
        <div class="max-w-4xl mx-auto">
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 text-center">Recent Status Updates</h3>
            <div class="space-y-4">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-3 h-3 bg-green-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-slate-900 dark:text-white">All systems operational</h4>
                                <span class="text-sm text-slate-500 dark:text-slate-400">2 hours ago</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Routine maintenance completed successfully. All services restored to full capacity.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-slate-900 dark:text-white">Scheduled maintenance</h4>
                                <span class="text-sm text-slate-500 dark:text-slate-400">4 hours ago</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Performing routine database optimization and security updates.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-3 h-3 bg-green-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-slate-900 dark:text-white">Performance optimization</h4>
                                <span class="text-sm text-slate-500 dark:text-slate-400">1 day ago</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400">Upgraded network infrastructure to improve connection speeds and reliability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update the last updated timestamp
document.getElementById('last-updated').textContent = new Date().toLocaleString();

// Auto-refresh every 30 seconds
setInterval(() => {
    document.getElementById('last-updated').textContent = new Date().toLocaleString();
}, 30000);
</script>
@endsection
