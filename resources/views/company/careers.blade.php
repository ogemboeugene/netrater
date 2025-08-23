@extends('layouts.app')

@section('title', 'Careers - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-50                    <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact HR
                </a>           <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact HR
                </a>           <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-block">
                    Contact HR
                </a>ext-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Join Our Team</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Build the future of internet connectivity in Kenya with NetRator
                </p>
            </div>
        </div>
    </div>

    <!-- Why Work With Us -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Why Work With Us?</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Join a team that's making a real difference</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Innovation-Driven</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        Work with cutting-edge technology and contribute to innovative solutions that impact thousands of lives.
                    </p>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Growth & Development</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        Continuous learning opportunities, professional development programs, and clear career progression paths.
                    </p>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700 text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">Work-Life Balance</h3>
                    <p class="text-slate-600 dark:text-slate-300">
                        Flexible working arrangements, competitive benefits, and a supportive work environment.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Openings -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Current Openings</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Join our growing team</p>
            </div>
            
            <div class="space-y-6">
                <!-- Job Opening 1 -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold text-slate-900 dark:text-white">Senior Network Engineer</h3>
                                <span class="ml-3 px-3 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 text-sm font-medium rounded-full">Full-time</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-3">
                                Lead our network infrastructure development and optimization projects across Kenya.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Nairobi</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">5+ years exp</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Networking</span>
                            </div>
                        </div>
                        <div class="mt-4 lg:mt-0 lg:ml-6">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Job Opening 2 -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold text-slate-900 dark:text-white">Customer Success Manager</h3>
                                <span class="ml-3 px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-sm font-medium rounded-full">Full-time</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-3">
                                Help our customers achieve success with NetRator's internet solutions and drive customer satisfaction.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Nairobi</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">3+ years exp</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Customer Relations</span>
                            </div>
                        </div>
                        <div class="mt-4 lg:mt-0 lg:ml-6">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Job Opening 3 -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold text-slate-900 dark:text-white">Software Developer</h3>
                                <span class="ml-3 px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-sm font-medium rounded-full">Full-time</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-3">
                                Develop and maintain our billing platform, customer portal, and internal management systems.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Remote/Nairobi</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">2+ years exp</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">PHP/Laravel</span>
                            </div>
                        </div>
                        <div class="mt-4 lg:mt-0 lg:ml-6">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Job Opening 4 -->
                <div class="bg-white dark:bg-slate-700 rounded-lg shadow-lg border border-slate-200 dark:border-slate-600 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-xl font-semibold text-slate-900 dark:text-white">Field Technician</h3>
                                <span class="ml-3 px-3 py-1 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-sm font-medium rounded-full">Full-time</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 mb-3">
                                Install, maintain, and troubleshoot network equipment at customer locations across various counties.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Multiple Locations</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">1+ years exp</span>
                                <span class="px-2 py-1 bg-slate-100 dark:bg-slate-600 text-slate-700 dark:text-slate-300 text-sm rounded">Technical</span>
                            </div>
                        </div>
                        <div class="mt-4 lg:mt-0 lg:ml-6">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                                Apply Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Benefits & Perks</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">We take care of our team</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-indigo-100 dark:bg-indigo-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Competitive Salary</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Market-leading compensation packages</p>
                </div>

                <div class="text-center">
                    <div class="bg-green-100 dark:bg-green-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Health Insurance</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Comprehensive medical coverage for you and family</p>
                </div>

                <div class="text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Learning Budget</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Annual budget for courses, conferences, and training</p>
                </div>

                <div class="text-center">
                    <div class="bg-orange-100 dark:bg-orange-900 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Flexible Hours</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Work-life balance with flexible scheduling</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Process -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Application Process</h2>
                <p class="text-xl text-slate-600 dark:text-slate-300">Simple and transparent hiring process</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">1</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Apply Online</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Submit your application and resume through our portal</p>
                </div>

                <div class="text-center">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">2</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Phone Screen</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Initial conversation with our HR team</p>
                </div>

                <div class="text-center">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">3</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Technical Interview</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Meet with team members and demonstrate your skills</p>
                </div>

                <div class="text-center">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">4</div>
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Final Decision</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300">Reference checks and offer letter</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">
                Don't See the Right Role?
            </h2>
            <p class="text-xl text-slate-600 dark:text-slate-300 mb-8">
                We're always looking for talented individuals. Send us your resume and we'll keep you in mind for future opportunities.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 sm:space-x-4 justify-center">
                <a href="mailto:careers@netratorke.com" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    Send Resume
                </a>
                <a href="{{ route('company.contact') }}" class="bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 text-center">
                    Contact HR
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
