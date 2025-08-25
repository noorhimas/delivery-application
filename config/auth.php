<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option defines the default authentication "guard" and password
    | reset "broker" for your application. You may change these values
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'customer' => [
        'driver' => 'session',
        'provider' => 'customers',
    ],

    'restaurant' => [
        'driver' => 'session',
        'provider' => 'restaurants',
    ],

    'rider' => [
        'driver' => 'session',
        'provider' => 'riders',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    'customers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Customer::class,
    ],

    'restaurants' => [
        'driver' => 'eloquent',
        'model' => App\Models\Restaurant::class,
    ],

    'riders' => [
        'driver' => 'eloquent',
        'model' => App\Models\Rider::class,
    ],
],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
