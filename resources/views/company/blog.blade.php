@extends('layouts.app')                    <div class="md:flex">
                        <div class="md:w-1/2">
                            <img src="https://via.placeholder.com/600x400/6366f1/ffffff?text=NetRator+Blog" 
                                 alt="Featured Article" 
                                 class="h-64 md:h-full w-full object-cover">
                        </div>ion('title', 'Blog - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">NetRator Blog</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Insights, updates, and industry trends from the NetRator team
                </p>
            </div>
        </div>
    </div>

    <!-- Featured Post -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Featured Article</h2>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                    <div class="md:flex">
                        <div class="md:w-1/2">
                            <div class="h-64 md:h-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="md:w-1/2 p-8">
                            <div class="flex items-center mb-3">
                                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 text-xs font-medium px-3 py-1 rounded-full">Technology</span>
                                <span class="text-slate-500 dark:text-slate-400 text-sm ml-3">December 15, 2024</span>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">
                                The Future of Internet Connectivity in Kenya: 5G and Beyond
                            </h3>
                            <p class="text-slate-600 dark:text-slate-300 mb-6">
                                Exploring how emerging technologies like 5G, satellite internet, and edge computing will transform 
                                how Kenyans access and use the internet. From rural connectivity to smart city initiatives, 
                                discover what's coming next in Kenya's digital transformation journey.
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        JM
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">John Mutua</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Chief Technology Officer</p>
                                    </div>
                                </div>
                                <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-200">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Categories -->
    <div class="bg-slate-50 dark:bg-slate-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-3 justify-center">
                <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium">All Posts</button>
                <button class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 dark:border-slate-600 transition-colors">Technology</button>
                <button class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 dark:border-slate-600 transition-colors">Industry News</button>
                <button class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 dark:border-slate-600 transition-colors">Customer Stories</button>
                <button class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 dark:border-slate-600 transition-colors">Tips & Guides</button>
                <button class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 dark:border-slate-600 transition-colors">Company Updates</button>
            </div>
        </div>
    </div>

    <!-- Recent Posts -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Recent Articles</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Blog Post 1 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <img src="https://via.placeholder.com/400x300/10b981/ffffff?text=WiFi+Tips" 
                         alt="WiFi Optimization Tips" 
                         class="h-48 w-full object-cover">
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs font-medium px-2 py-1 rounded">Tips & Guides</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Dec 10, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            10 Ways to Optimize Your WiFi Connection at Home
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            Simple tips and tricks to improve your internet speed and reliability without upgrading your plan.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    SK
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Sarah Kiprotich</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 2 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-xs font-medium px-2 py-1 rounded">Industry News</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Dec 8, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            Kenya's Digital Economy Growth Reaches New Heights in 2024
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            Analysis of Kenya's digital transformation and the role of internet infrastructure in economic growth.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    RO
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Robert Otieno</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 3 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <div class="h-48 bg-gradient-to-br from-orange-400 to-red-500 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-xs font-medium px-2 py-1 rounded">Customer Stories</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Dec 5, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            How NetRator Transformed Education in Rural Nakuru
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            A heartwarming story about how reliable internet access changed the learning experience for students.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    GM
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Grace Mwangi</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 4 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <div class="h-48 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-teal-100 dark:bg-teal-900 text-teal-800 dark:text-teal-200 text-xs font-medium px-2 py-1 rounded">Technology</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Dec 3, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            Enhanced Security Features in NetRator's Network Infrastructure
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            Learn about the latest security measures we've implemented to protect your data and privacy.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-teal-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    DK
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">David Kimani</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 5 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <div class="h-48 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 text-xs font-medium px-2 py-1 rounded">Company Updates</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Dec 1, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            NetRator Expands to Three New Counties in Western Kenya
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            Exciting news as we bring high-speed internet access to more communities across Kenya.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    MK
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Mary Kihara</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 6 -->
                <article class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:shadow-xl transition-shadow duration-200">
                    <div class="h-48 bg-gradient-to-br from-pink-400 to-red-500 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="bg-pink-100 dark:bg-pink-900 text-pink-800 dark:text-pink-200 text-xs font-medium px-2 py-1 rounded">Tips & Guides</span>
                            <span class="text-slate-500 dark:text-slate-400 text-xs ml-2">Nov 28, 2024</span>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            Understanding Data Usage: Make Your Plan Last Longer
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">
                            Practical tips for monitoring and managing your data consumption to get the most value from your plan.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-pink-500 rounded-full flex items-center justify-center text-white font-semibold text-xs">
                                    AN
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">Agnes Njeri</span>
                            </div>
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 text-sm font-medium">
                                Read →
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Load More -->
            <div class="text-center mt-12">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                    Load More Articles
                </button>
            </div>
        </div>
    </div>

    <!-- Newsletter Signup -->
    <div class="bg-slate-50 dark:bg-slate-800 py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Stay Updated</h2>
            <p class="text-xl text-slate-600 dark:text-slate-300 mb-8">
                Subscribe to our newsletter for the latest updates, tips, and industry insights.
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
        </div>
    </div>
</div>
@endsection
