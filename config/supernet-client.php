<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supernet API Key
    |--------------------------------------------------------------------------
    |
    | Your Supernet project API key. You can find this in your project settings.
    |
    */
    'api_key' => env('SUPERNET_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Supernet API URL
    |--------------------------------------------------------------------------
    |
    | The URL of your Supernet instance API endpoint.
    |
    */
    'api_url' => env('SUPERNET_API_URL', 'https://supernet.on-forge.com/api/v1/errors'),

    /*
    |--------------------------------------------------------------------------
    | Environments
    |--------------------------------------------------------------------------
    |
    | Only report errors from these environments. Set to ['*'] to report from
    | all environments.
    |
    */
    'environments' => ['production', 'staging'],

    /*
    |--------------------------------------------------------------------------
    | Report Quietly
    |--------------------------------------------------------------------------
    |
    | When true, exceptions thrown during error reporting will be silently
    | caught so they don't interfere with your application.
    |
    */
    'report_quietly' => true,

    /*
    |--------------------------------------------------------------------------
    | Redacted Body Fields
    |--------------------------------------------------------------------------
    |
    | These request body fields will be sent as '[REDACTED]' instead of their
    | actual values. Add any fields that may contain sensitive data.
    |
    */
    'redacted_fields' => [
        'password',
        'password_confirmation',
        '_token',
    ],

    /*
    |--------------------------------------------------------------------------
    | Redacted Headers
    |--------------------------------------------------------------------------
    |
    | These request headers will be sent as '[REDACTED]' instead of their
    | actual values. Add any headers that may contain sensitive data.
    |
    */
    'redacted_headers' => [
        'authorization',
        'cookie',
        'x-api-key',
        'x-csrf-token',
    ],
];
