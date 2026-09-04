<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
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

    'smsalert' => [
        'api_key' => env('SMSALERT_API_KEY'),
        'sender_id' => env('SMSALERT_SENDER_ID', 'GLDKRT'),
    ],

    'payglocal' => [
        'merchant_id' => env('PAYGLOCAL_MERCHANT_ID'),
        'api_key' => env('PAYGLOCAL_API_KEY'),
        'api_secret' => env('PAYGLOCAL_API_SECRET'),
        'sandbox' => env('PAYGLOCAL_SANDBOX', true),
    ],

];
