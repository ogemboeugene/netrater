<?php

return [

    /*
    |--------------------------------------------------------------------------
    | NetRator Application Settings
    |--------------------------------------------------------------------------
    */

    'app_name' => env('APP_NAME', 'NetRator WiFi Billing'),
    'app_version' => '1.0.0',
    'app_description' => 'Professional WiFi Billing System with Captive Portal',

    /*
    |--------------------------------------------------------------------------
    | Currency Settings
    |--------------------------------------------------------------------------
    */

    'default_currency' => env('DEFAULT_CURRENCY', 'USD'),
    'supported_currencies' => ['USD', 'EUR', 'GBP', 'KES', 'NGN', 'GHS', 'ZAR'],

    /*
    |--------------------------------------------------------------------------
    | Router Configuration
    |--------------------------------------------------------------------------
    */

    'router' => [
        'api_timeout' => env('ROUTER_API_TIMEOUT', 30),
        'default_mikrotik_port' => env('MIKROTIK_DEFAULT_PORT', 8728),
        'health_check_interval' => 300, // 5 minutes
        'session_sync_interval' => 60,  // 1 minute
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Configuration
    |--------------------------------------------------------------------------
    */

    'session' => [
        'timeout_buffer' => env('SESSION_TIMEOUT_BUFFER', 300), // 5 minutes
        'cleanup_interval' => 3600, // 1 hour
        'max_concurrent_sessions' => 1000,
        'usage_alert_thresholds' => [80, 90], // Percentage thresholds
    ],

    /*
    |--------------------------------------------------------------------------
    | Captive Portal Configuration
    |--------------------------------------------------------------------------
    */

    'captive_portal' => [
        'url' => env('CAPTIVE_PORTAL_URL', 'http://192.168.1.1/captive'),
        'redirect_success' => '/dashboard',
        'redirect_failure' => '/login',
        'guest_access_enabled' => true,
        'social_login_enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    */

    'payments' => [
        'enabled_gateways' => ['stripe', 'paypal', 'flutterwave', 'mpesa'],
        'default_gateway' => 'stripe',
        'webhook_timeout' => 30,
        'receipt_generation' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Voucher System Configuration
    |--------------------------------------------------------------------------
    */

    'vouchers' => [
        'default_code_length' => 8,
        'qr_code_enabled' => true,
        'bulk_generation_limit' => 1000,
        'expiry_notification_days' => 7,
    ],

    /*
    |--------------------------------------------------------------------------
    | USSD Configuration
    |--------------------------------------------------------------------------
    */

    'ussd' => [
        'enabled' => env('USSD_ENABLED', true),
        'session_timeout' => 180, // 3 minutes
        'max_menu_depth' => 5,
        'balance_check_enabled' => true,
        'plan_purchase_enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    */

    'api' => [
        'rate_limit' => env('API_RATE_LIMIT', 60),
        'version' => 'v1',
        'throttle_attempts' => 60,
        'throttle_decay' => 1,
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */

    'security' => [
        'login_rate_limit' => env('LOGIN_RATE_LIMIT', 5),
        'password_min_length' => 8,
        'require_email_verification' => true,
        'require_phone_verification' => false,
        'two_factor_enabled' => false,
        'audit_logging' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring & Analytics
    |--------------------------------------------------------------------------
    */

    'monitoring' => [
        'telescope_enabled' => env('TELESCOPE_ENABLED', true),
        'horizon_enabled' => env('HORIZON_ENABLED', true),
        'performance_monitoring' => true,
        'error_tracking' => true,
        'usage_analytics' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Reports Configuration
    |--------------------------------------------------------------------------
    */

    'reports' => [
        'default_format' => 'pdf',
        'supported_formats' => ['pdf', 'csv', 'xlsx'],
        'max_records' => 10000,
        'cache_duration' => 3600, // 1 hour
    ],

    /*
    |--------------------------------------------------------------------------
    | UI/UX Configuration
    |--------------------------------------------------------------------------
    */

    'ui' => [
        'theme' => 'default',
        'dark_mode_enabled' => true,
        'animations_enabled' => true,
        'toast_duration' => 5000, // 5 seconds
        'pagination_per_page' => 25,
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    */

    'backup' => [
        'enabled' => true,
        'schedule' => 'daily',
        'retention_days' => 30,
        'include_uploads' => true,
    ],

];
