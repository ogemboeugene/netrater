@extends('layouts.app')

@section('title', 'Careers - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 md:mb-6">Join Our Team</h1>
                <p class="text-lg md:text-xl text-indigo-100 max-w-3xl mx-auto">
                    Build the future of internet connectivity in Kenya with NetRator
                </p>
            </div>
        </div>
    </div>

    <!-- Why Work With Us -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Why Work With Us?</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">Join a team that's making a real difference</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-700">
                    <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Innovation</h3>
                    <p class="text-slate-600 dark:text-slate-300">Work with cutting-edge technology and contribute to innovative solutions that impact thousands of users.</p>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-700">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Growth</h3>
                    <p class="text-slate-600 dark:text-slate-300">Unlimited opportunities for professional and personal growth in a rapidly expanding company.</p>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 md:p-8 text-center hover:shadow-lg transition-all duration-200 border border-slate-200 dark:border-slate-700">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20a3 3 0 01-3-3v-2a3 3 0 013-3h10a3 3 0 013 3v2a3 3 0 01-3 3m-8-5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Impact</h3>
                    <p class="text-slate-600 dark:text-slate-300">Make a meaningful impact on communities across Kenya by connecting them to the digital world.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Openings -->
    <div class="bg-slate-50 dark:bg-slate-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Current Openings</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">Find your perfect role with us</p>
            </div>
            
            <div class="space-y-6">
                <!-- Job Opening 1 -->
                <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg p-6 md:p-8 border border-slate-200 dark:border-slate-600">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-2">Senior Software Engineer</h3>
                            <div class="flex flex-wrap gap-2 md:gap-3 mb-3">
                                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm font-medium">Remote</span>
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">Senior Level</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">
                                Lead development of our core billing and management systems. Work with Laravel, Vue.js, and modern web technologies.
                            </p>
                            <div class="flex items-center text-slate-500 dark:text-slate-400 text-sm">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                </svg>
                                Nairobi, Kenya
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                            <button class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Job Opening 2 -->
                <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg p-6 md:p-8 border border-slate-200 dark:border-slate-600">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-2">Network Operations Engineer</h3>
                            <div class="flex flex-wrap gap-2 md:gap-3 mb-3">
                                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                                <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 px-3 py-1 rounded-full text-sm font-medium">On-site</span>
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">Mid Level</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">
                                Monitor and maintain our network infrastructure. Ensure optimal performance and reliability of our services.
                            </p>
                            <div class="flex items-center text-slate-500 dark:text-slate-400 text-sm">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                </svg>
                                Mombasa, Kenya
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                            <button class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Job Opening 3 -->
                <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg p-6 md:p-8 border border-slate-200 dark:border-slate-600">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-2">Customer Success Manager</h3>
                            <div class="flex flex-wrap gap-2 md:gap-3 mb-3">
                                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                                <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-sm font-medium">Hybrid</span>
                                <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm font-medium">Entry Level</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-4">
                                Help our customers succeed with our services. Build relationships and ensure customer satisfaction and retention.
                            </p>
                            <div class="flex items-center text-slate-500 dark:text-slate-400 text-sm">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                </svg>
                                Kisumu, Kenya
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                            <button class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-600 px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Benefits & Perks</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">We take care of our team</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Health Insurance</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Comprehensive medical, dental, and vision coverage</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Performance Bonuses</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Quarterly and annual performance-based rewards</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Flexible Schedule</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Work-life balance with flexible hours and remote options</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-orange-100 dark:bg-orange-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Learning Budget</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Annual budget for courses, conferences, and certification</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Culture -->
    <div class="bg-slate-50 dark:bg-slate-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Our Culture</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">What makes NetRator special</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-center">
                <div>
                    <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white mb-6">Diversity & Inclusion</h3>
                    <div class="space-y-4">
                        <p class="text-slate-600 dark:text-slate-300">
                            We believe that diverse teams build better products. Our inclusive environment welcomes people from all backgrounds, experiences, and perspectives.
                        </p>
                        <p class="text-slate-600 dark:text-slate-300">
                            We're committed to creating equal opportunities for everyone and fostering a culture where every voice is heard and valued.
                        </p>
                    </div>
                </div>
                <div class="bg-white dark:bg-slate-700 rounded-xl p-6 md:p-8 shadow-lg border border-slate-200 dark:border-slate-600">
                    <div class="grid grid-cols-2 gap-6 text-center">
                        <div>
                            <div class="text-2xl md:text-3xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">45%</div>
                            <div class="text-sm text-slate-600 dark:text-slate-300">Women in Leadership</div>
                        </div>
                        <div>
                            <div class="text-2xl md:text-3xl font-bold text-purple-600 dark:text-purple-400 mb-2">12</div>
                            <div class="text-sm text-slate-600 dark:text-slate-300">Counties Represented</div>
                        </div>
                        <div>
                            <div class="text-2xl md:text-3xl font-bold text-green-600 dark:text-green-400 mb-2">95%</div>
                            <div class="text-sm text-slate-600 dark:text-slate-300">Employee Satisfaction</div>
                        </div>
                        <div>
                            <div class="text-2xl md:text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">8</div>
                            <div class="text-sm text-slate-600 dark:text-slate-300">Languages Spoken</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Process -->
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-4">Application Process</h2>
            <p class="text-lg text-slate-600 dark:text-slate-300 mb-8 md:mb-12">
                Simple, transparent, and designed to find the best fit for both you and our team
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8">
                <div class="text-center">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-indigo-600 dark:text-indigo-400 font-bold">1</span>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Apply</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Submit your application and resume online</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-purple-600 dark:text-purple-400 font-bold">2</span>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Review</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Our team reviews your qualifications</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-green-600 dark:text-green-400 font-bold">3</span>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Interview</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Virtual or in-person interview process</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-blue-100 dark:bg-blue-900 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-blue-600 dark:text-blue-400 font-bold">4</span>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Welcome</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Join the team and start making an impact</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Ready to Join Us?</h2>
            <p class="text-lg md:text-xl text-indigo-100 mb-8">
                Don't see the perfect role? We're always looking for talented individuals.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('company.contact') }}" class="bg-white text-indigo-600 hover:bg-indigo-50 px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                    Contact HR
                </a>
                <a href="{{ route('company.contact') }}" class="bg-indigo-500 hover:bg-indigo-400 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200 border border-indigo-400">
                    Send Resume
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
