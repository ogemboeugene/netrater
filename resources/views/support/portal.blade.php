@extends('layouts.app')

@section('title', 'Support Portal - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Support Portal</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Get help, find answers, and manage your support requests
                </p>
            </div>
        </div>
    </div>

    <!-- Quick Support Options -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">How Can We Help You?</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Choose the best way to get support</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Live Chat -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center hover:shadow-xl transition-shadow duration-200">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Live Chat</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Get instant help from our support team. Available 24/7 for urgent issues.
                    </p>
                    <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 w-full">
                        Start Chat
                    </button>
                    <div class="mt-3 text-sm text-green-600 dark:text-green-400 font-medium">● Online Now</div>
                </div>

                <!-- Phone Support -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center hover:shadow-xl transition-shadow duration-200">
                    <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Phone Support</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Speak directly with our technical experts for complex issues.
                    </p>
                    <a href="tel:+254700123456" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 w-full inline-block">
                        Call Now
                    </a>
                    <div class="mt-3 text-sm text-slate-500 dark:text-slate-400">+254 700 123 456</div>
                </div>

                <!-- Email Support -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center hover:shadow-xl transition-shadow duration-200">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4">Email Support</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Send detailed questions and get comprehensive answers within 2 hours.
                    </p>
                    <a href="mailto:support@netratorke.com" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 w-full inline-block">
                        Send Email
                    </a>
                    <div class="mt-3 text-sm text-slate-500 dark:text-slate-400">support@netratorke.com</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Knowledge Base & FAQ -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Knowledge Base</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Find answers to common questions</p>
            </div>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-12">
                <div class="relative">
                    <input type="text" placeholder="Search for help articles..." 
                        class="w-full px-6 py-4 pl-12 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white text-lg">
                    <svg class="w-6 h-6 text-slate-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Categories -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Getting Started -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <div class="flex items-center mb-4">
                        <div class="bg-indigo-100 dark:bg-indigo-900 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-slate-900 dark:text-white">Getting Started</h3>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">How to register for NetRator</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Choosing the right plan</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Setting up your connection</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">First-time login guide</a></li>
                    </ul>
                </div>

                <!-- Billing & Payments -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 dark:bg-green-900 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-slate-900 dark:text-white">Billing & Payments</h3>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">How to pay with M-Pesa</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Understanding your bill</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Voucher redemption</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Refund policy</a></li>
                    </ul>
                </div>

                <!-- Technical Support -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg p-6 border border-slate-200 dark:border-slate-600">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-100 dark:bg-orange-900 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-slate-900 dark:text-white">Technical Support</h3>
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Troubleshooting connection issues</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Improving WiFi speed</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Router configuration</a></li>
                        <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Device compatibility</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Tickets -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
                <div class="p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Create Support Ticket</h2>
                        <p class="text-slate-600 dark:text-slate-300">Can't find what you're looking for? Submit a detailed support request.</p>
                    </div>
                    
                    <form class="max-w-2xl mx-auto space-y-6" action="#" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="ticket_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Your Name</label>
                                <input type="text" id="ticket_name" name="name" required
                                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label for="ticket_email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email Address</label>
                                <input type="email" id="ticket_email" name="email" required
                                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div>
                            <label for="ticket_category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Category</label>
                            <select id="ticket_category" name="category" required
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white">
                                <option value="">Select a category</option>
                                <option value="technical">Technical Issue</option>
                                <option value="billing">Billing & Payments</option>
                                <option value="account">Account Management</option>
                                <option value="service">Service Request</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="ticket_priority" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Priority</label>
                            <select id="ticket_priority" name="priority" required
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white">
                                <option value="low">Low - General inquiry</option>
                                <option value="medium" selected>Medium - Normal issue</option>
                                <option value="high">High - Service impacting</option>
                                <option value="urgent">Urgent - Service down</option>
                            </select>
                        </div>

                        <div>
                            <label for="ticket_subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Subject</label>
                            <input type="text" id="ticket_subject" name="subject" required
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                placeholder="Brief description of your issue">
                        </div>

                        <div>
                            <label for="ticket_description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Description</label>
                            <textarea id="ticket_description" name="description" rows="6" required
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                placeholder="Please provide detailed information about your issue, including any error messages, steps to reproduce, and what you expected to happen."></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200">
                            Submit Support Ticket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Still Need Help?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Emergency Hotline</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">+254 700 URGENT</p>
                </div>
                
                <div>
                    <div class="bg-green-100 dark:bg-green-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Email Support</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">support@netratorke.com</p>
                </div>
                
                <div>
                    <div class="bg-purple-100 dark:bg-purple-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Business Hours</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Mon-Fri 8AM-6PM</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
