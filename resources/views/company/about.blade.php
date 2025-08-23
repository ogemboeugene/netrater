@extends('layouts.app')

@section('title', 'About Us - NetRator')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 md:mb-6">About NetRator</h1>
                <p class="text-lg md:text-xl text-indigo-100 max-w-3xl mx-auto">
                    Revolutionizing internet connectivity across Kenya with professional WiFi billing solutions
                </p>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="py-12 md:py-16 bg-white dark:bg-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                <div class="bg-slate-50 dark:bg-slate-700 rounded-xl shadow-lg p-6 md:p-8 border border-slate-200 dark:border-slate-600">
                    <div class="text-3xl text-indigo-600 dark:text-indigo-400 mb-4">🎯</div>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-4">Our Mission</h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        To provide reliable, affordable, and accessible internet connectivity to every corner of Kenya, 
                        empowering communities with the digital tools they need to thrive in the modern world.
                    </p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700 rounded-xl shadow-lg p-6 md:p-8 border border-slate-200 dark:border-slate-600">
                    <div class="text-3xl text-purple-600 dark:text-purple-400 mb-4">👁️</div>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-4">Our Vision</h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        To be Kenya's leading internet service provider, known for innovation, reliability, and 
                        exceptional customer service, connecting every Kenyan to unlimited possibilities.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Story -->
    <div class="bg-slate-100 dark:bg-slate-800 py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Our Story</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300 max-w-3xl mx-auto">
                    From humble beginnings to becoming a trusted name in Kenya's internet industry
                </p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center">
                <div class="space-y-6">
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Founded in 2020, NetRator began as a vision to democratize internet access across Kenya. 
                        Our founders recognized the growing digital divide in rural and urban areas and set out 
                        to create solutions that would bridge this gap.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Today, we serve over 50,000 active users across 15 counties, providing not just internet 
                        connectivity but comprehensive WiFi billing and management solutions that help businesses 
                        and communities stay connected.
                    </p>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Our commitment to innovation, reliability, and customer satisfaction has made us a trusted 
                        partner for internet service providers, schools, businesses, and individuals throughout Kenya.
                    </p>
                </div>
                <div class="bg-white dark:bg-slate-700 rounded-xl p-6 md:p-8 shadow-lg border border-slate-200 dark:border-slate-600">
                    <h3 class="text-lg md:text-xl font-semibold text-slate-900 dark:text-white mb-4">Key Milestones</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-indigo-600 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-medium text-slate-900 dark:text-white">2020</div>
                                <div class="text-sm text-slate-600 dark:text-slate-300">Company founded in Nairobi</div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-indigo-600 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-medium text-slate-900 dark:text-white">2021</div>
                                <div class="text-sm text-slate-600 dark:text-slate-300">Expanded to 5 counties</div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-indigo-600 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-medium text-slate-900 dark:text-white">2023</div>
                                <div class="text-sm text-slate-600 dark:text-slate-300">Reached 25,000 users</div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-indigo-600 rounded-full mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="font-medium text-slate-900 dark:text-white">2024</div>
                                <div class="text-sm text-slate-600 dark:text-slate-300">50,000+ users across 15 counties</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="py-12 md:py-16 bg-white dark:bg-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Our Values</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">The principles that guide everything we do</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-600">
                    <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Innovation</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        We continuously innovate to provide cutting-edge solutions that meet our customers' evolving needs.
                    </p>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-600">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Reliability</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Our customers depend on us for consistent, high-quality internet service, and we deliver.
                    </p>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-600">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20a3 3 0 01-3-3v-2a3 3 0 013-3h10a3 3 0 013 3v2a3 3 0 01-3 3m-8-5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Community</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        We're committed to serving our communities and contributing to Kenya's digital transformation.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Impact Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Our Impact</h2>
                <p class="text-lg text-indigo-100">Making a difference across Kenya</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
                <div class="text-center bg-white/20 dark:bg-white/10 backdrop-blur rounded-xl p-4 md:p-6">
                    <div class="text-2xl md:text-4xl font-bold text-indigo-900 dark:text-white mb-2">50,000+</div>
                    <div class="text-indigo-700 dark:text-indigo-200 text-sm md:text-base">Active Users</div>
                </div>
                
                <div class="text-center bg-white/20 dark:bg-white/10 backdrop-blur rounded-xl p-4 md:p-6">
                    <div class="text-2xl md:text-4xl font-bold text-indigo-900 dark:text-white mb-2">15</div>
                    <div class="text-indigo-700 dark:text-indigo-200 text-sm md:text-base">Counties Served</div>
                </div>
                
                <div class="text-center bg-white/20 dark:bg-white/10 backdrop-blur rounded-xl p-4 md:p-6">
                    <div class="text-2xl md:text-4xl font-bold text-indigo-900 dark:text-white mb-2">99.9%</div>
                    <div class="text-indigo-700 dark:text-indigo-200 text-sm md:text-base">Uptime</div>
                </div>
                
                <div class="text-center bg-white/20 dark:bg-white/10 backdrop-blur rounded-xl p-4 md:p-6">
                    <div class="text-2xl md:text-4xl font-bold text-indigo-900 dark:text-white mb-2">24/7</div>
                    <div class="text-indigo-700 dark:text-indigo-200 text-sm md:text-base">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="py-12 md:py-16 bg-slate-50 dark:bg-slate-800">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">
                Ready to Experience Better Internet?
            </h2>
            <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 mb-8">
                Join thousands of satisfied customers who trust NetRator for their internet needs.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 sm:space-x-4 justify-center">
                <a href="{{ route('plans.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    View Plans
                </a>
                <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
