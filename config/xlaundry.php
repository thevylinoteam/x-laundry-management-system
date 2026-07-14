<?php

return [

    /*
    |--------------------------------------------------------------------------
    | X-Laundry Platform Configuration
    |--------------------------------------------------------------------------
    | Static, environment-driven defaults. Most user-facing values are stored
    | in the `settings` table and editable from the admin panel; these serve
    | as sensible fallbacks for a fresh install.
    */

    'currency' => env('XLAUNDRY_CURRENCY', 'NGN'),
    'currency_symbol' => env('XLAUNDRY_CURRENCY_SYMBOL', '₦'),

    'payments' => [
        'paystack' => [
            'public_key' => env('PAYSTACK_PUBLIC_KEY'),
            'secret_key' => env('PAYSTACK_SECRET_KEY'),
            'merchant_email' => env('PAYSTACK_MERCHANT_EMAIL'),
        ],
        'flutterwave' => [
            'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
            'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
            'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY'),
        ],
    ],

    'contact' => [
        'whatsapp' => env('WHATSAPP_NUMBER'),
        'phone' => env('CONTACT_PHONE'),
    ],

    'maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    /*
    | The template ships three homepage layouts. This selects the default
    | active homepage; overridable via the `active_homepage` setting.
    */
    'homepages' => [
        'laundry-services' => 'Laundry Services',
        'dry-cleaning' => 'Dry Cleaning',
        'laundry-dry-services' => 'Laundry & Dry Services',
    ],
];
