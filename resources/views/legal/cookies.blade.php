@extends('layouts.app')

@section('title', 'Cookie Policy - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Cookie Policy</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Understanding how we use cookies and tracking technologies
                </p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
                <div class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                    Last updated: December 15, 2024
                </div>

                <div class="prose prose-lg dark:prose-invert max-w-none">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">1. What Are Cookies?</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Cookies are small text files that are stored on your device when you visit our website. They help us provide you with a better experience by remembering your preferences, analyzing website usage, and enabling certain functionalities.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">2. Types of Cookies We Use</h2>
                    
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">2.1 Essential Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        These cookies are necessary for the website to function properly. They enable basic functions like page navigation, access to secure areas, and form submissions.
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg mb-6">
                        <p class="text-slate-600 dark:text-slate-300 text-sm">
                            <strong>Examples:</strong> Session cookies, authentication cookies, load balancing cookies
                        </p>
                    </div>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">2.2 Functional Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        These cookies enhance functionality and personalization. They remember your choices and preferences to provide a more personalized experience.
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg mb-6">
                        <p class="text-slate-600 dark:text-slate-300 text-sm">
                            <strong>Examples:</strong> Language preferences, theme selection (dark/light mode), remembered login details
                        </p>
                    </div>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">2.3 Analytics Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        These cookies help us understand how visitors use our website by collecting information about page visits, time spent on pages, and user interactions.
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg mb-6">
                        <p class="text-slate-600 dark:text-slate-300 text-sm">
                            <strong>Examples:</strong> Google Analytics, page view tracking, user journey analysis
                        </p>
                    </div>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">2.4 Marketing Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        These cookies track visitors across websites to display relevant advertisements and measure the effectiveness of advertising campaigns.
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg mb-6">
                        <p class="text-slate-600 dark:text-slate-300 text-sm">
                            <strong>Examples:</strong> Retargeting pixels, social media tracking, advertising campaign cookies
                        </p>
                    </div>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">3. Cookie Duration</h2>
                    
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">3.1 Session Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        These temporary cookies are deleted when you close your browser. They are used for essential website functions and maintaining your session.
                    </p>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">3.2 Persistent Cookies</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        These cookies remain on your device for a set period or until you delete them. They remember your preferences across multiple visits.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">4. Third-Party Cookies</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        We may use third-party services that set their own cookies on your device. These include:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li><strong>Google Analytics:</strong> For website performance analysis</li>
                        <li><strong>Payment Processors:</strong> For secure transaction processing</li>
                        <li><strong>Social Media Platforms:</strong> For social sharing functionality</li>
                        <li><strong>Customer Support Tools:</strong> For live chat and help desk features</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">5. Cookie Management and Control</h2>
                    
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">5.1 Browser Settings</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        You can control cookies through your browser settings. Most browsers allow you to:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>View and delete cookies</li>
                        <li>Block cookies from specific websites</li>
                        <li>Block third-party cookies</li>
                        <li>Clear all cookies when you close your browser</li>
                        <li>Receive notifications when cookies are being set</li>
                    </ul>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">5.2 Browser-Specific Instructions</h3>
                    <div class="space-y-4 mb-6">
                        <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                            <p class="text-slate-600 dark:text-slate-300 text-sm">
                                <strong>Chrome:</strong> Settings > Advanced > Privacy and security > Cookies and other site data
                            </p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                            <p class="text-slate-600 dark:text-slate-300 text-sm">
                                <strong>Firefox:</strong> Options > Privacy & Security > Cookies and Site Data
                            </p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                            <p class="text-slate-600 dark:text-slate-300 text-sm">
                                <strong>Safari:</strong> Preferences > Privacy > Manage Website Data
                            </p>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                            <p class="text-slate-600 dark:text-slate-300 text-sm">
                                <strong>Edge:</strong> Settings > Site permissions > Cookies and site data
                            </p>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">6. Impact of Disabling Cookies</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        Disabling cookies may affect your experience on our website:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>Some features may not work properly</li>
                        <li>You may need to log in repeatedly</li>
                        <li>Personalized preferences may not be saved</li>
                        <li>Website performance tracking may be impaired</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">7. Mobile Devices</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Mobile browsers also support cookie management. You can typically find these settings in your mobile browser's privacy or security settings. Some mobile apps may use similar tracking technologies, which can be controlled through your device's app settings.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">8. Updates to This Policy</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        We may update this Cookie Policy to reflect changes in our practices or applicable laws. We will notify you of any material changes by posting the updated policy on our website and updating the "Last updated" date.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">9. Your Consent</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        By continuing to use our website, you consent to our use of cookies as described in this policy. You can withdraw your consent at any time by disabling cookies in your browser settings or contacting us directly.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">10. Contact Us</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        If you have questions about our use of cookies, please contact us:
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Email:</strong> privacy@netratorke.com</p>
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Phone:</strong> +254 700 123 456</p>
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Address:</strong> NetRator House, Kenyatta Avenue, P.O. Box 12345-00100, Nairobi, Kenya</p>
                    </div>
                </div>

                <!-- Cookie Preferences Button -->
                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-600">
                    <div class="text-center">
                        <button onclick="showCookiePreferences()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                            Manage Cookie Preferences
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showCookiePreferences() {
    alert('Cookie preferences panel would open here. This would allow users to customize their cookie settings for different categories (essential, functional, analytics, marketing).');
}
</script>
@endsection
