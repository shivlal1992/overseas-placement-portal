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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'resume' => [
    // paste ONLY the tunnel base, no trailing slash
    'url' => env('RESUME_API_URL', 'http://127.0.0.1:8001'),
],

 'matcher' => ['url' => env('MATCHER_BASE_URL', 'https://psychological-criterion-territories-metres.trycloudflare.com')],
  
  'ai_metrics' => [
    'url' => env('AI_METRICS_URL', 'http://127.0.0.1:8025'),
    'key' => env('METRICS_API_KEY'),
],

];
