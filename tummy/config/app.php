<?php

/*
|--------------------------------------------------------------------------
| config/app.php — Application Configuration
|--------------------------------------------------------------------------
| Core app settings. Laravel reads these on every request.
| Sensitive values are pulled from .env file via env() helper.
|--------------------------------------------------------------------------
*/

return [

    'name'     => env('APP_NAME', 'EduPay'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => (bool) env('APP_DEBUG', false),
    'url'      => env('APP_URL', 'http://localhost'),
    'timezone' => 'Asia/Kolkata',
    'locale'   => 'en',
    'key'      => env('APP_KEY'),
    'cipher'   => 'AES-256-CBC',

    // ── Custom Admin Credentials (read from .env) ──────────
    'admin_email'    => env('ADMIN_EMAIL', 'admin@edupay.com'),
    'admin_password' => env('ADMIN_PASSWORD', 'admin123'),

    // ── Service Providers ───────────────────────────────────
    'providers' => Illuminate\Support\ServiceProvider::defaultProviders()->merge([
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        App\Providers\BroadcastServiceProvider::class,
    ])->toArray(),

    // ── Class Aliases ───────────────────────────────────────
    'aliases' => Illuminate\Support\Facades\Facade::defaultAliases()->merge([
        'PDF' => Barryvdh\DomPDF\Facade\Pdf::class,
    ])->toArray(),

];
