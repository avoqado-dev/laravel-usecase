<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\Middleware\WithDatabaseTransaction;
use AvoqadoDev\UseCase\Tests\Fixtures\SimpleRequest;
use AvoqadoDev\UseCase\Tests\Fixtures\TransactionalRequest;
use Illuminate\Support\Facades\DB;

it('wraps transactional requests in database transaction', function () {
    $middleware = new WithDatabaseTransaction;
    $request = new TransactionalRequest('test');
    $executed = false;

    DB::shouldReceive('transaction')
        ->once()
        ->andReturnUsing(function ($callback) use (&$executed) {
            $executed = true;

            return $callback();
        });

    $result = $middleware->handle($request, fn () => 'result');

    expect($executed)->toBeTrue()
        ->and($result)->toBe('result');
});

it('does not wrap non-transactional requests', function () {
    $middleware = new WithDatabaseTransaction;
    $request = new SimpleRequest('test');

    DB::shouldReceive('transaction')->never();

    $result = $middleware->handle($request, fn () => 'result');

    expect($result)->toBe('result');
});

it('respects transaction attempts configuration', function () {
    $middleware = new WithDatabaseTransaction;
    $request = new TransactionalRequest('test');

    DB::shouldReceive('transaction')
        ->once()
        ->withArgs(function ($callback, $attempts) {
            return $attempts === 1;
        })
        ->andReturn('result');

    $middleware->handle($request, fn () => 'result');
});
