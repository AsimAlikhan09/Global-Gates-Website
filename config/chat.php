<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Live Chat
    |--------------------------------------------------------------------------
    |
    | Toggle the visitor/staff live chat. The transport is Reverb by default
    | but the client falls back to polling when the websocket is down, so
    | chat still works on shared hosting without a running Reverb server.
    |
    */

    'enabled' => env('CHAT_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Public websocket credentials
    |--------------------------------------------------------------------------
    |
    | Safe to embed in public (page-cached) markup — these identify the
    | channel namespace, not a user. The secret never leaves the server.
    |
    */

    'ws' => [
        'key' => env('REVERB_APP_KEY', ''),
        'host' => env('REVERB_HOST', ''),
        'port' => (int) env('REVERB_PORT', 8080),
        'scheme' => env('REVERB_SCHEME', 'http'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Behaviour
    |--------------------------------------------------------------------------
    */

    'history_limit' => (int) env('CHAT_HISTORY_LIMIT', 50),

    'poll_interval_open' => (int) env('CHAT_POLL_OPEN', 5000),

    'poll_interval_closed' => (int) env('CHAT_POLL_CLOSED', 30000),

];
