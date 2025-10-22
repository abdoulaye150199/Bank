<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure various settings for your API
    |
    */

    'base_url' => env('API_BASE_URL', 'http://api.banque.example.com/api/v1'),
    
    'version' => 'v1',
    
    'pagination' => [
        'per_page' => 15,
        'max_per_page' => 100,
    ],
];