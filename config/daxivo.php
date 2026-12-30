<?php

return [
    'lead_recipient' => env('DAXIVO_LEAD_RECIPIENT'),
    'deploy_token' => env('DAXIVO_DEPLOY_TOKEN'),
    'turnstile_site_key' => env('TURNSTILE_SITE_KEY'),
    'turnstile_secret_key' => env('TURNSTILE_SECRET_KEY'),
    'stripe_key' => env('STRIPE_KEY'),
    'stripe_secret' => env('STRIPE_SECRET'),
    'firebase' => [
        'api_key' => env('FIREBASE_API_KEY', 'AIzaSyAwKw-YBAMxL6ZS7VOsXmE8pUbTFmf_UXA'),
        'auth_domain' => env('FIREBASE_AUTH_DOMAIN', 'daxivo-altitude1.firebaseapp.com'),
        'project_id' => env('FIREBASE_PROJECT_ID', 'daxivo-altitude1'),
        'storage_bucket' => env('FIREBASE_STORAGE_BUCKET', 'daxivo-altitude1.firebasestorage.app'),
        'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID', '947163059852'),
        'app_id' => env('FIREBASE_APP_ID', '1:947163059852:web:c1bf59f07f800134fccda9'),
    ],
    'chatwoot' => [
        'base_url' => env('CHATWOOT_BASE_URL', 'https://app.chatwoot.com'),
        'website_token' => env('CHATWOOT_WEBSITE_TOKEN'),
    ],
];
