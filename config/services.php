<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'indiapost' => [
        'base_url' => env(
            'INDIAPOST_API_URL',
            'https://test.cept.gov.in/beextcustomer/v1'
        ),
        'username' => env('INDIAPOST_USERNAME'),
        'password' => env('INDIAPOST_PASSWORD'),
    ],

    'razorpay' => [
        'key'    => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],
    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI'),
    ],
    
    'currency' => [
    'url' => env(
        'CURRENCY_API_URL',
        'https://open.er-api.com/v6/latest/INR'
    ),
],

'shiprocket' => [
    'enabled'        => filter_var(env('SHIPROCKET_ENABLED', false), FILTER_VALIDATE_BOOL),
    'mode'           => strtolower((string) env('SHIPROCKET_MODE', 'demo')),
    'email'          => env('SHIPROCKET_EMAIL'),
    'password'       => env('SHIPROCKET_PASSWORD'),
    'pickup'         => env('SHIPROCKET_PICKUP_LOCATION') ?: 'Primary',
    'pickup_pincode' => env('SHIPROCKET_PICKUP_PINCODE'),
    'base_url'       => rtrim((string) env('SHIPROCKET_BASE_URL', 'https://apiv2.shiprocket.in/v1/external'), '/'),
    'webhook_secret' => env('SHIPROCKET_WEBHOOK_SECRET'),
],

];