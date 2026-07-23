<?php

return [
    /*
    |---------------------------------------------------------------------------
    | Firebase
    |---------------------------------------------------------------------------
    |
    | Feature-flag the integration. When `enabled = false`, the LogSmsDriver
    | OTP flow continues to work and Firebase code is bypassed. Flip to true
    | once you've created a Firebase project and filled in the keys below.
    |
    */

    'enabled' => env('FIREBASE_ENABLED', false),

    'project_id' => env('FIREBASE_PROJECT_ID'),

    // Service account credentials for the server (Admin SDK).
    // Provide ONE of:
    //   FIREBASE_CREDENTIALS_PATH: absolute path to service-account JSON file
    //   FIREBASE_CREDENTIALS_JSON: the JSON file contents inlined as a string
    'credentials' => [
        'path' => env('FIREBASE_CREDENTIALS_PATH'),
        'json' => env('FIREBASE_CREDENTIALS_JSON'),
    ],

    // Public Web-app config (safe to expose to the browser).
    'web' => [
        'api_key' => env('FIREBASE_API_KEY'),
        'auth_domain' => env('FIREBASE_AUTH_DOMAIN'),
        'project_id' => env('FIREBASE_PROJECT_ID'),
        'storage_bucket' => env('FIREBASE_STORAGE_BUCKET'),
        'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID'),
        'app_id' => env('FIREBASE_APP_ID'),
    ],
];
