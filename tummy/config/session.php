<?php

/*
|--------------------------------------------------------------------------
| config/session.php — Session Configuration
|--------------------------------------------------------------------------
| We use file-based sessions to store admin login state.
| session('admin_logged_in') is how we track login in AdminMiddleware.
|--------------------------------------------------------------------------
*/

return [

    'driver'          => env('SESSION_DRIVER', 'file'),
    'lifetime'        => env('SESSION_LIFETIME', 120),
    'expire_on_close' => false,
    'encrypt'         => false,
    'files'           => storage_path('framework/sessions'),
    'connection'      => env('SESSION_CONNECTION'),
    'table'           => 'sessions',
    'store'           => env('SESSION_STORE'),
    'lottery'         => [2, 100],
    'cookie'          => env('SESSION_COOKIE', 'edu_pay_session'),
    'path'            => '/',
    'domain'          => env('SESSION_DOMAIN'),
    'secure'          => env('SESSION_SECURE_COOKIE'),
    'http_only'       => true,
    'same_site'       => 'lax',
];
