<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'defer' => (bool) env('TELEGRAM_DEFER', true),
    ],

    // Boîtes e-mail relevées pour le dashboard ; l'administration (Paramètres → E-mails) prime sur ces valeurs.
    'mailboxes' => [
        // Serveur choisi d'après le domaine de l'adresse, sinon IMAP_HOST.
        'hosts' => [
            'gmail.com' => 'imap.gmail.com',
            // LWS : mail.<domaine> est refusé, son certificat est au nom de lwspanel.com.
            'camerautokey.com' => 'mail79.lwspanel.com',
            '3kautoservices.com' => 'mail99.lwspanel.com',
        ],
        'host' => env('IMAP_HOST', 'imap.gmail.com'),
        'port' => env('IMAP_PORT', 993),
        'shop' => ['address' => env('SHOP_EMAIL'), 'password' => env('SHOP_EMAIL_PASSWORD')],
        'garage' => ['address' => env('GARAGE_EMAIL'), 'password' => env('GARAGE_EMAIL_PASSWORD')],
    ],

    'cron' => [
        'secret' => env('CRON_SECRET'),
    ],

];
