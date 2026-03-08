<?php

/*
|--------------------------------------------------------------------------
| config/services.php — Third-Party Service Credentials
|--------------------------------------------------------------------------
| Razorpay API keys are stored here, read from .env
| Get keys from: https://dashboard.razorpay.com → Settings → API Keys
|--------------------------------------------------------------------------
*/

return [

    'razorpay' => [
        // Support both legacy and current env key names.
        'key_id'     => env('RAZORPAY_KEY_ID', env('RAZORPAY_KEY')),
        'key_secret' => env('RAZORPAY_KEY_SECRET', env('RAZORPAY_SECRET')),
    ],

];
