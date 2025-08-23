@extends('layouts.app')

@section('title', 'About Us - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors                  <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact Us
                </a>           <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact Us
                </a>ration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">About NetRator</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Revolutionizing internet access across Kenya with innovative WiFi billing solutions
                </p>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                    <div class="text-3xl text-indigo-600 dark:text-indigo-400 mb-4">🎯</div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Our Mission</h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        To provide reliable, affordable, and accessible internet connectivity to every corner of Kenya, 
                        empowering communities with the digital tools they need to thrive in the modern world.
                    </p>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                    <div class="text-3xl text-purple-600 dark:text-purple-400 mb-4">👁️</div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Our Vision</h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        To be Kenya's leading internet service provider, known for innovation, reliability, and 
                        exceptional customer service, connecting every Kenyan to unlimited possibilities.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Story -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Our Story</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Building connections, one network at a time</p>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="prose prose-lg dark:prose-invert mx-auto">
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                        Founded in 2018, NetRator began as a small startup with a big dream: to democratize internet access across Kenya. 
                        Our founders, experienced telecommunications engineers, recognized the growing digital divide in our communities 
                        and set out to bridge it with innovative, affordable solutions.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                        Starting with just a handful of WiFi hotspots in Nairobi, we've grown to serve thousands of customers 
                        across multiple counties. Our flexible billing system allows customers to pay only for what they use, 
                        making high-speed internet accessible to everyone, regardless of their economic situation.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Today, NetRator continues to innovate, integrating mobile money payments, expanding our network coverage, 
                        and developing new technologies to ensure reliable, fast internet for all Kenyans.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Values -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Our Values</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">The principles that guide everything we do</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">Innovation</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        We continuously innovate to provide cutting-edge solutions that meet our customers' evolving needs.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">Reliability</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        Our customers depend on us for consistent, high-quality internet service, and we deliver.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">Community</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        We're committed to serving our communities and contributing to Kenya's digital transformation.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Our Impact</h2>
                <p class="text-xl text-indigo-100">Making a difference across Kenya</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">50,000+</div>
                    <div class="text-indigo-200">Active Users</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">15</div>
                    <div class="text-indigo-200">Counties Served</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">99.9%</div>
                    <div class="text-indigo-200">Uptime</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">24/7</div>
                    <div class="text-indigo-200">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">
                Ready to Experience Better Internet?
            </h2>
            <p class="text-xl text-slate-600 dark:text-slate-300 mb-8">
                Join thousands of satisfied customers who trust NetRator for their internet needs.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 sm:space-x-4 justify-center">
                <a href="{{ route('plans.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    View Plans
                </a>
                <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
