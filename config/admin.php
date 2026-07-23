<?php

return [
    /*
    |---------------------------------------------------------------------------
    | Admin emails
    |---------------------------------------------------------------------------
    |
    | Comma-separated list of emails (in .env) whose accounts get admin access:
    | the /admin intake tool, moderation views, etc. Lightweight gate — no
    | roles table, just an env-driven allowlist. Add the founder's email here.
    |
    */
    'emails' => array_filter(array_map('trim', explode(',', (string) env('ADMIN_EMAILS', '')))),

    /*
    |---------------------------------------------------------------------------
    | System user (owns posted-on-behalf listings until claimed)
    |---------------------------------------------------------------------------
    */
    'system_email' => env('ADMIN_SYSTEM_EMAIL', 'system@bhadabinadalal.local'),

    /*
    |---------------------------------------------------------------------------
    | Intake token (for the Chrome extension)
    |---------------------------------------------------------------------------
    |
    | The Chrome extension sends this as Authorization: Bearer <token>.
    | Generate a long random string and set INTAKE_API_TOKEN in .env. Empty =
    | the capture endpoint refuses all requests (returns 503).
    |
    */
    'intake_token' => env('INTAKE_API_TOKEN'),

    /*
    |---------------------------------------------------------------------------
    | Anthropic / Claude API for the listing parser
    |---------------------------------------------------------------------------
    */
    'anthropic' => [
        'api_key' => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-haiku-4-5-20251001'),
        'max_tokens' => 1024,
    ],
];
