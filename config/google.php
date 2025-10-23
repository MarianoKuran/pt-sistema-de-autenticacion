<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google reCAPTCHA Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for Google reCAPTCHA.
    |
    */
    'recaptcha' => [
        'site_key' => env('GOOGLE_CAPTCHA_KEY', ''),
        'secret_key' => env('GOOGLE_CAPTCHA_SECRET', ''),
    ],

];