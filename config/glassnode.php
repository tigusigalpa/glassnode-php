<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Glassnode API Key
    |--------------------------------------------------------------------------
    |
    | Your Glassnode API key, sent on every request via the X-Api-Key
    | header by default. Get one at https://studio.glassnode.com/settings/api.
    |
    */
    'api_key' => env('GLASSNODE_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the Glassnode Basic API.
    |
    */
    'base_url' => env('GLASSNODE_BASE_URL', 'https://api.glassnode.com'),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | Request timeout in seconds.
    |
    */
    'timeout' => env('GLASSNODE_TIMEOUT', 15.0),

    /*
    |--------------------------------------------------------------------------
    | Retry Attempts & Delay
    |--------------------------------------------------------------------------
    |
    | Number of automatic retries on HTTP 429 (rate limited) responses, and
    | the base delay (in seconds) used for exponential backoff between
    | retries: retry_delay * 2^(attempt - 1).
    |
    */
    'retry_attempts' => env('GLASSNODE_RETRY_ATTEMPTS', 0),

    'retry_delay' => env('GLASSNODE_RETRY_DELAY', 1.0),

    /*
    |--------------------------------------------------------------------------
    | Authentication Mode
    |--------------------------------------------------------------------------
    |
    | 'header' (default, recommended) — sends the API key via X-Api-Key.
    | 'query' — sends the API key via the api_key query parameter.
    |
    */
    'auth_mode' => env('GLASSNODE_AUTH_MODE', 'header'),

    /*
    |--------------------------------------------------------------------------
    | User-Agent
    |--------------------------------------------------------------------------
    |
    | The User-Agent header value sent with every request.
    |
    */
    'user_agent' => env('GLASSNODE_USER_AGENT', 'glassnode-php/1.0.0'),

    /*
    |--------------------------------------------------------------------------
    | Application ID
    |--------------------------------------------------------------------------
    |
    | Optional application identifier appended to the User-Agent header,
    | separated by a space. Useful for identifying your application in
    | Glassnode's server logs without exposing secrets.
    |
    */
    'app_id' => env('GLASSNODE_APP_ID', ''),
];
