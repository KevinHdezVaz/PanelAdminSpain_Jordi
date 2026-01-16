<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable Banking Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Enable Banking API integration
    |
    */

    'env' => env('ENABLE_BANKING_ENV', 'sandbox'),
    
    'client_id' => env('ENABLE_BANKING_CLIENT_ID'),
    
    'api_url' => env('ENABLE_BANKING_API_URL', 'https://api.enablebanking.com'),
    
    'redirect_url' => env('ENABLE_BANKING_REDIRECT_URL'),
    
    'private_key_path' => storage_path('keys/enable_banking_private.pem'),
    
    // Endpoints
    'endpoints' => [
        'auth' => '/auth',
        'token' => '/token',
        'accounts' => '/accounts',
        'transactions' => '/accounts/{accountId}/transactions',
        'balances' => '/accounts/{accountId}/balances',
        'aspsp' => '/aspsps',
    ],
    
    // Scopes para Account Information Service
    'scopes' => 'aisp',
    
    // Duración del access token en segundos (por defecto 90 días)
    'token_duration' => 7776000,
];