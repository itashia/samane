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
    'kavenegar' => [
        'sender' => '2000660110',
        'api_key' => '58725752697871724454656C705A4F70634C433249785774466D2F64726E683439764C4C645058655735733D',
    ],
    'liara' => [
        'key' => env('LIARA_API_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VySUQiOiI2N2Q3MDNmZWE0YjU2YzE1Mzg2MWQ5MWQiLCJ0eXBlIjoiYXV0aCIsImlhdCI6MTc1Njk4OTE5M30.MQix-g22GwZ1bThouqmhN62e8I69bAgtO0BPdsEvjPM'),
        'model' => env('LIARA_MODEL', 'google/gemini-2.0-flash-001'),
        'base_url' => env('LIARA_BASE_URL', 'https://ai.liara.ir/api/v1/689b6f23a8b1b6944da4e139'),
    ],
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
