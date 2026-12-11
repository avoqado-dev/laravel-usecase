<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\Middleware\LoggerMiddleware;
use AvoqadoDev\UseCase\Middleware\ReadFromWriteDatabase;
use AvoqadoDev\UseCase\Middleware\WithAtomicLock;
use AvoqadoDev\UseCase\Middleware\WithCache;
use AvoqadoDev\UseCase\Middleware\WithDatabaseTransaction;

return [
    /*
    |--------------------------------------------------------------------------
    | Default Middleware Stack
    |--------------------------------------------------------------------------
    |
    | Define the global middleware that will be applied to all use case
    | executions. Middleware is executed in the order defined here.
    |
    */
    'middleware' => [
        ReadFromWriteDatabase::class,
        LoggerMiddleware::class,
        WithAtomicLock::class,
        WithCache::class,
        WithDatabaseTransaction::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Handler Resolution
    |--------------------------------------------------------------------------
    |
    | Define how handlers are resolved from the container.
    | Default: RequestClass + 'Handler' suffix
    |
    */
    'handler_suffix' => 'Handler',

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Configure how use case execution is logged.
    |
    | Values of "masked_keys" are replaced with "********" in logged request
    | payloads (case-insensitive, including nested arrays). They are also
    | never flashed back to the session when a business rule redirects.
    |
    */
    'logging' => [
        'enabled' => env('USECASE_LOGGING_ENABLED', true),
        'channel' => env('USECASE_LOG_CHANNEL', null),
        'masked_keys' => [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'secret',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Business Rule Exception Rendering
    |--------------------------------------------------------------------------
    |
    | "render": "auto" returns JSON when the request expects JSON. Otherwise
    | form submissions redirect back with the message in the "business_rule"
    | error key (like validation errors), and page loads (GET/HEAD) render
    | the app's HTTP error page for the rule's status, like abort().
    | "json" always returns JSON (for API-only apps).
    |
    | "expose_context": include the rule's context() in JSON responses.
    | Off by default, since context may hold internal data.
    |
    | "business_rule_status_code": the status for rules that do not
    | implement HasStatusCode.
    |
    */
    'render' => 'auto',

    'expose_context' => false,

    'business_rule_status_code' => 422,
];
