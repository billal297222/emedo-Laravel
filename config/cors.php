<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'sso/*', 'saml2/*', 'login'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',    // Vite React dev server
        'http://127.0.0.1:5173',

        'https://thebookingnest.com',
        'https://the-booking-nest.netlify.app',
        'https://emedo.softvencefsd.xyz',  // Your live frontend domain
        
        'https://e-medo.vercel.app',
        'https://thebookingnest.com',
        'https://the-booking-nest.netlify.app',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
