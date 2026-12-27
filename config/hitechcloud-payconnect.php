<?php

// HiTechCloud Pay Connect: configuration of hitechcloud/payconnect-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-payconnect-config

return [
    // API base URL; empty uses the SDK default (https://payconnect-api.hitechcloud.vn/v1).
    'base_url' => env('HITECHCLOUD_PAYCONNECT_URL'),

    // API key.
    'key' => env('HITECHCLOUD_PAYCONNECT_KEY'),

    // API secret used to sign requests (HMAC-SHA256).
    'secret' => env('HITECHCLOUD_PAYCONNECT_SECRET'),

    // Webhook signing secret and maximum age of the signed timestamp in seconds (0 disables the age check).
    'webhook_secret' => env('HITECHCLOUD_PAYCONNECT_WEBHOOK_SECRET'),
    'webhook_tolerance' => (int) env('HITECHCLOUD_PAYCONNECT_WEBHOOK_TOLERANCE', 300),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_PAYCONNECT_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_PAYCONNECT_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_PAYCONNECT_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
