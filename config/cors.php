<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    /*
     * Origins yang diizinkan diatur lewat env CORS_ALLOWED_ORIGINS.
     * Pisahkan dengan koma untuk beberapa origin, contoh:
     *   CORS_ALLOWED_ORIGINS=https://pos.example.com,https://admin.example.com
     *
     * Default: localhost:3000 untuk development.
     */
    'allowed_origins' => array_values(array_filter(
        array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000')))
    )),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 86400,   // cache preflight 24 jam

    'supports_credentials' => true,

];
