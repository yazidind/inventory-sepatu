<?php

return [
    'oauth' => [
        'provider' => env('OAUTH_PROVIDER', 'google'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', rtrim((string) env('APP_URL', 'http://localhost'), '/').'/auth/google/callback'),
    ],

    'kiriminaja' => [
        'endpoint' => env('KIRIMINAJA_ENDPOINT', 'https://api.kiriminaja.id/v1/shipments'),
        'api_key' => env('KIRIMINAJA_API_KEY'),
    ],

    'doku' => [
        'client_id' => env('DOKU_CLIENT_ID'),
        'secret_key' => env('DOKU_SECRET_KEY'),
        'environment' => env('DOKU_ENV', 'sandbox'),
        'endpoint' => env('DOKU_ENV', 'sandbox') === 'production'
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com',
    ],
];
