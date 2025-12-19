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
    */
    'logging' => [
        'enabled' => env('USECASE_LOGGING_ENABLED', true),
        'channel' => env('USECASE_LOG_CHANNEL', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Business Rule Exception HTTP Status
    |--------------------------------------------------------------------------
    |
    | The HTTP status code to return when a business rule fails.
    |
    */
    'business_rule_status_code' => 422,
];
