@extends('layouts.app')

@section('title', 'Terms of Service - NetRator')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Terms of Service</h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    Agreement governing the use of NetRator services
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
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">1. Acceptance of Terms</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        By accessing or using NetRator's internet services, website, or platform ("Services"), you agree to be bound by these Terms of Service ("Terms"). If you do not agree to these Terms, please do not use our Services.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">2. Description of Services</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        NetRator provides internet connectivity services, including but not limited to:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>WiFi internet access and broadband services</li>
                        <li>Voucher-based billing and payment systems</li>
                        <li>Customer portal and account management</li>
                        <li>Technical support and customer service</li>
                        <li>Network infrastructure and equipment provision</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">3. User Accounts and Registration</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        To use certain features of our Services, you must register for an account. You agree to:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>Provide accurate, current, and complete information</li>
                        <li>Maintain and update your account information</li>
                        <li>Keep your account credentials secure and confidential</li>
                        <li>Notify us immediately of any unauthorized access</li>
                        <li>Be responsible for all activities under your account</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">4. Acceptable Use Policy</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        You agree not to use our Services for any unlawful or prohibited purposes, including:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>Violating any applicable laws or regulations</li>
                        <li>Infringing on intellectual property rights</li>
                        <li>Transmitting harmful, offensive, or illegal content</li>
                        <li>Attempting to gain unauthorized access to systems</li>
                        <li>Interfering with network operations or other users</li>
                        <li>Using the service for commercial purposes without authorization</li>
                        <li>Distributing malware, viruses, or other harmful code</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">5. Payment Terms and Billing</h2>
                    
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">5.1 Fees and Charges</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        You agree to pay all applicable fees for the Services you use. Fees are charged according to your selected plan and usage. All prices are in Kenyan Shillings (KSH) unless otherwise specified.
                    </p>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">5.2 Payment Methods</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        We accept payments through various methods including M-Pesa, bank transfers, and other approved payment platforms. Payment must be made in advance for prepaid services.
                    </p>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">5.3 Refunds</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Refunds are provided according to our refund policy. Unused voucher credits may be eligible for refund within 30 days of purchase, subject to terms and conditions.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">6. Service Availability and Performance</h2>
                    
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">6.1 Service Levels</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        While we strive to provide reliable service, we do not guarantee uninterrupted or error-free service. Internet speeds may vary based on network conditions, location, and usage patterns.
                    </p>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-3">6.2 Maintenance and Downtime</h3>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        We may perform scheduled maintenance that temporarily interrupts service. We will provide reasonable notice of planned maintenance whenever possible.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">7. Privacy and Data Protection</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        Your privacy is important to us. Our collection and use of personal information is governed by our Privacy Policy, which is incorporated into these Terms by reference.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">8. Intellectual Property</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        All content, software, and materials provided through our Services are protected by intellectual property laws. You may not copy, modify, distribute, or create derivative works without our express written permission.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">9. Limitation of Liability</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        To the maximum extent permitted by law, NetRator shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of our Services. Our total liability is limited to the amount paid by you for the Services in the 12 months preceding the claim.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">10. Indemnification</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        You agree to indemnify and hold NetRator harmless from any claims, damages, losses, or expenses arising from your use of the Services, violation of these Terms, or infringement of any third-party rights.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">11. Termination</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        We may terminate or suspend your account and access to Services at any time for:
                    </p>
                    <ul class="list-disc list-inside text-slate-600 dark:text-slate-300 mb-6 space-y-2">
                        <li>Violation of these Terms</li>
                        <li>Non-payment of fees</li>
                        <li>Fraudulent or abusive behavior</li>
                        <li>Legal or regulatory requirements</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">12. Governing Law and Disputes</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        These Terms are governed by the laws of Kenya. Any disputes shall be resolved through arbitration in Nairobi, Kenya, or through the competent courts of Kenya.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">13. Changes to Terms</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        We reserve the right to modify these Terms at any time. We will notify users of material changes through our website or direct communication. Continued use of Services after changes constitutes acceptance of the updated Terms.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">14. Severability</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-6">
                        If any provision of these Terms is found to be invalid or unenforceable, the remaining provisions shall remain in full force and effect.
                    </p>

                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">15. Contact Information</h2>
                    <p class="text-slate-600 dark:text-slate-300 mb-4">
                        For questions about these Terms, please contact us:
                    </p>
                    <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Email:</strong> legal@netratorke.com</p>
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Phone:</strong> +254 700 123 456</p>
                        <p class="text-slate-600 dark:text-slate-300 mb-2"><strong>Address:</strong> NetRator House, Kenyatta Avenue, P.O. Box 12345-00100, Nairobi, Kenya</p>
                        <p class="text-slate-600 dark:text-slate-300"><strong>Customer Service:</strong> support@netratorke.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
