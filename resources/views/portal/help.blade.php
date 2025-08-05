@extends('layouts.app')

@section('title', 'Help Center - NetRator')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800">
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-4">
                Help <span class="bg-gradient-to-r from-blue-600 to-teal-600 bg-clip-text text-transparent">Center</span>
            </h1>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Get help with your WiFi connection and account
            </p>
        </div>

        <!-- FAQ Section -->
        <div class="max-w-4xl mx-auto mb-16">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 text-center">Frequently Asked Questions</h2>
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFAQ(1)">
                        <h3 class="font-semibold text-slate-900 dark:text-white">How do I connect to WiFi?</h3>
                        <svg id="faq-icon-1" class="w-5 h-5 text-slate-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-content-1" class="hidden px-6 pb-4">
                        <p class="text-slate-600 dark:text-slate-400">
                            1. Select "NetRator-WiFi" from your device's WiFi networks<br>
                            2. Open your browser - you'll be redirected to our portal<br>
                            3. Choose a plan or redeem a voucher<br>
                            4. Complete payment and start browsing
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFAQ(2)">
                        <h3 class="font-semibold text-slate-900 dark:text-white">What payment methods are accepted?</h3>
                        <svg id="faq-icon-2" class="w-5 h-5 text-slate-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-content-2" class="hidden px-6 pb-4">
                        <p class="text-slate-600 dark:text-slate-400">
                            We accept all major credit cards, PayPal, M-Pesa, and bank transfers. All payments are processed securely through our encrypted payment gateway.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFAQ(3)">
                        <h3 class="font-semibold text-slate-900 dark:text-white">How fast is the internet connection?</h3>
                        <svg id="faq-icon-3" class="w-5 h-5 text-slate-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-content-3" class="hidden px-6 pb-4">
                        <p class="text-slate-600 dark:text-slate-400">
                            Our internet speeds range from 5 Mbps for basic plans up to 100 Mbps for premium plans. Actual speeds may vary based on network conditions and your device capabilities.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center" onclick="toggleFAQ(4)">
                        <h3 class="font-semibold text-slate-900 dark:text-white">Can I use multiple devices?</h3>
                        <svg id="faq-icon-4" class="w-5 h-5 text-slate-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-content-4" class="hidden px-6 pb-4">
                        <p class="text-slate-600 dark:text-slate-400">
                            Basic plans allow 1 device, while premium plans support up to 3 devices simultaneously. Each plan clearly shows the device limit.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Need More Help?</h2>
                    <p class="text-slate-600 dark:text-slate-400">Our support team is here to assist you</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Live Chat -->
                    <div class="text-center p-6 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Live Chat</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Get instant help from our support team</p>
                        <button class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white font-medium py-2 px-4 rounded-lg hover:from-blue-700 hover:to-teal-700 transition-all duration-200">
                            Start Chat
                        </button>
                    </div>

                    <!-- Email Support -->
                    <div class="text-center p-6 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200">
                        <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Email Support</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Send us a detailed message</p>
                        <a href="mailto:support@netratorwifi.com" class="block w-full bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-medium py-2 px-4 rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition-all duration-200">
                            Send Email
                        </a>
                    </div>
                </div>

                <!-- Phone Support -->
                <div class="mt-6 text-center p-6 bg-gradient-to-r from-blue-50 to-teal-50 dark:from-blue-900/20 dark:to-teal-900/20 rounded-xl">
                    <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Phone Support</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-2">Available 24/7 for urgent issues</p>
                    <a href="tel:+1234567890" class="text-lg font-bold text-blue-600 dark:text-blue-400 hover:underline">
                        +1 (234) 567-8900
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFAQ(id) {
    const content = document.getElementById(`faq-content-${id}`);
    const icon = document.getElementById(`faq-icon-${id}`);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>
@endsection
