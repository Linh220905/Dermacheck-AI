<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DermaAI Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for DermaAI application
    |
    */

    'django' => [
        'base_url' => env('DJANGO_BASE_URL', 'http://127.0.0.1:8081'),
        'api_url' => env('DJANGO_API_URL', 'http://127.0.0.1:8081/api'),
        'timeout' => env('DJANGO_TIMEOUT', 30),
    ],

    'app' => [
        'name' => 'DermaCheck AI',
        'version' => '1.0.0',
        'environment' => env('APP_ENV', 'local'),
    ],

    'api' => [
        'prefix' => 'django',
        'health_check_interval' => 60, // seconds
    ],
];
