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
            'guard' => 'web',
            'passwords' => 'users',
        ],
    
        'guards' => [
            'web' => [
                'driver' => 'session',
                'provider' => 'users',
            ],
            
            'admin' => [
                'driver' => 'session',
                'provider' => 'admins',
            ],
            
            'seller' => [
        'driver' => 'session',
        'provider' => 'sellers',
    ],
        ],
    
        'providers' => [
            'users' => [
                'driver' => 'eloquent',
                'model' => App\Models\User::class,
            ],
            
            'admins' => [
                'driver' => 'eloquent',
                'model' => App\Models\Admin::class,
            ],
            
            'sellers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Seller::class,
    ],
        ],
    
        'passwords' => [
            'users' => [
                'provider' => 'users',
                'table' => 'password_reset_tokens',
                'expire' => 60,
                'throttle' => 60,
            ],
            
            'admins' => [
                'provider' => 'admins',
                'table' => 'password_reset_tokens',
                'expire' => 60,
                'throttle' => 60,
            ],
            
            'sellers' => [
                'provider' => 'sellers',
                'table' => 'password_reset_tokens',
                'expire' => 60,
                'throttle' => 60,
            ],
        ],
    
        'password_timeout' => 10800,
    ];