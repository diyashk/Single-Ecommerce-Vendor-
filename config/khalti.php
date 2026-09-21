<?php

return [

    'secret_key' => env('KHALTI_SECRET_KEY'),

    'base_url' => env('KHALTI_BASE_URL', 'https://dev.khalti.com/api/v2'),

    'initiate_url' => env('KHALTI_INITIATE_URL', 'https://dev.khalti.com/api/v2/epayment/initiate/'),

    'lookup_url' => env('KHALTI_LOOKUP_URL', 'https://dev.khalti.com/api/v2/epayment/lookup/'),

    'website_url' => env('APP_URL', 'http://localhost'),

];
