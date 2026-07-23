<?php

return [
    'driver' => env('SMS_DRIVER', 'log'),
    'from' => env('SMS_FROM', 'Unistate'),

    'sparrow' => [
        'token' => env('SPARROW_SMS_TOKEN', ''),
        'from' => env('SPARROW_SMS_FROM', 'Demo'),
    ],
];
