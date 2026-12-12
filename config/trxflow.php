<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment SMS senders
    |--------------------------------------------------------------------------
    |
    | Only SMS from these sender IDs are accepted from paired devices. The
    | Android app applies the same whitelist before uploading anything.
    |
    */

    'allowed_senders' => ['bKash', 'NAGAD', '16216'],

    'device_online_threshold_seconds' => (int) env('TRXFLOW_DEVICE_ONLINE_SECONDS', 120),

    'pairing_token_ttl_minutes' => (int) env('TRXFLOW_PAIRING_TTL_MINUTES', 10),

    'checkout_ttl_minutes' => (int) env('TRXFLOW_CHECKOUT_TTL_MINUTES', 30),

    /*
    | An SMS can only settle a checkout if it arrived no earlier than this many
    | minutes before the checkout was created (blocks reuse of old TrxIDs).
    */

    'sms_match_window_minutes' => (int) env('TRXFLOW_SMS_MATCH_WINDOW_MINUTES', 60),

    'checkout_max_failed_attempts' => (int) env('TRXFLOW_CHECKOUT_MAX_FAILED_ATTEMPTS', 5),

    /*
    | Require https:// for API calls and merchant webhook/redirect URLs.
    | Defaults to on in production.
    */

    'enforce_https' => (bool) env('TRXFLOW_ENFORCE_HTTPS', env('APP_ENV') === 'production'),

    'webhook_backoff_seconds' => [60, 300, 1800, 7200, 43200],

    'webhook_timeout_seconds' => 10,

];
