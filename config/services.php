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

    'recaptcha' => [
    'site_key' => env('RECAPTCHA_SITE_KEY', '6LeE-iQrAAAAAHHzG43dxLe0DWIopSeqwihnlMKP'),
    'secret' => env('RECAPTCHA_SECRET', '6LeE-iQrAAAAAHHzG43dxLe0DWIopSeqwihnlMKP'),
],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'roboflow' => [
        'api_key' => env('ROBOFLOW_API_KEY'),
        'api_url' => env('ROBOFLOW_API_URL', 'https://detect.roboflow.com/infer/workflows/recigestordetectoryolo11/clasificador-de-basura-para-laravel-1782338383962'),
    ],

];
