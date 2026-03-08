<?php

/*
|--------------------------------------------------------------------------
| config/mail.php — Mail Configuration
|--------------------------------------------------------------------------
| Gmail SMTP settings. Set actual values in .env file.
| Gmail App Password: Google Account → Security → 2FA → App Passwords
|--------------------------------------------------------------------------
*/

return [

    'default' => env('MAIL_MAILER', 'smtp'),

    'mailers' => [
        'smtp' => [
            'transport'  => 'smtp',
            'host'       => env('MAIL_HOST', 'smtp.gmail.com'),
            'port'       => env('MAIL_PORT', 587),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username'   => env('MAIL_USERNAME'),
            'password'   => env('MAIL_PASSWORD'),
            'timeout'    => null,
        ],
    ],

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@edupay.com'),
        'name'    => env('MAIL_FROM_NAME', 'EduPay System'),
    ],

];
