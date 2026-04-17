<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'twilio' => [
        'sid' => env('TWILIO_AUTH_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'whatsapp_from' => env('TWILIO_WHATSAPP_FROM')
    ],

    'skynet' => [
        'base_url' => env('SKYNET_BASE_URL'),
        'api_key' => env('SKYNET_API_KEY'),
    ],

 'tcra' => [
    'base_url' => env('TCRA_BASE_URL', 'https://196.32.240.71:9443'),  // Remove /v1/api/
    'operator_code' => env('TCRA_OPERATOR_CODE', '1007'),
    'integration_id' => env('TCRA_INTEGRATION_ID', '1007'),
    'token_id' => env('TCRA_TOKEN_ID'),
    'verify_ssl' => env('TCRA_VERIFY_SSL', false),
    'timeout' => env('TCRA_TIMEOUT', 60),
    'retries' => env('TCRA_RETRIES', 3),
    'retry_delay' => env('TCRA_RETRY_DELAY', 500),

    'keys' => [
        'private_key' => storage_path(env('TCRA_PRIVATE_KEY_PATH', 'tcra/keys/fit_private_key.pem')),
        'public_key' => storage_path(env('TCRA_PUBLIC_KEY_PATH', 'tcra/keys/fit_public_key.pem')),
        'tcra_public_key' => storage_path(env('TCRA_TCRA_PUBLIC_KEY_PATH', 'tcra/keys/tcra_public_key.pem')),
    ],
],
// ==============================================
// INTEGRATION CONFIG (Production Ready)
// ==============================================

'integration' => [
    'master_key'     => env('INTEGRATION_MASTER_KEY'),

    'token_prefix'   => env('INTEGRATION_TOKEN_PREFIX', 'temp_'),

    'token_lifetime_minutes' => env('INTEGRATION_TOKEN_LIFETIME_MINUTES', 3),

    'last_mile' => [
        'client_id'     => env('INTEGRATION_LAST_MILE_CLIENT_ID'),
        'client_secret' => env('INTEGRATION_LAST_MILE_CLIENT_SECRET'),
        'base_url'      => env('INTEGRATION_LAST_MILE_BASE_URL'),
        'token_url'     => env('INTEGRATION_LAST_MILE_TOKEN_URL'),
        'events_url'    => env('INTEGRATION_LAST_MILE_EVENTS_URL'),
    ],
],



];
