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

    'phicommerce' => [
        // Production credentials must be provided via .env only (never hardcoded here).
        'mid' => env('PHICOMMERCE_MID', env('APP_ENV', 'local') === 'production' ? '' : 'T_88882'),
        'secret_key' => env('PHICOMMERCE_SECRET_KEY', env('APP_ENV', 'local') === 'production' ? '' : 'abc'),
        'url' => env('PHICOMMERCE_URL', env('APP_ENV', 'local') === 'production' ? '' : 'https://uat.stage.phicommerce.com/pg/api/v2/initiateSale'),
        'command_url' => env('PHICOMMERCE_COMMAND_URL', env('APP_ENV', 'local') === 'production' ? '' : 'https://uat.stage.phicommerce.com/pg/api/command'),
    ],

    'browsershot' => [
        'chrome_path' => env('BROWSERSHOT_CHROME_PATH'),
        'node_binary' => env('BROWSERSHOT_NODE_BINARY'),
        'npm_binary' => env('BROWSERSHOT_NPM_BINARY'),
    ],

];
