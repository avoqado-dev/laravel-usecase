<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Log;
use Suhailpallimalil\UseCase\Middleware\LoggerMiddleware;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequest;

beforeEach(function () {
    config(['usecase.logging.enabled' => true]);
});

it('logs request received', function () {
    $middleware = new LoggerMiddleware();
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with('Request received: SimpleRequest', \Mockery::any());
    Log::shouldReceive('info')
        ->once()
        ->with('Request succeeded: SimpleRequest');

    $middleware->handle($request, fn () => 'result');
});

it('logs request failure', function () {
    $middleware = new LoggerMiddleware();
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with('Request received: SimpleRequest', \Mockery::any());
    Log::shouldReceive('error')
        ->once()
        ->with('Request failed: SimpleRequest', \Mockery::any());

    try {
        $middleware->handle($request, fn () => throw new Exception('Test error'));
    } catch (Exception $e) {
        expect($e->getMessage())->toBe('Test error');
    }
});

it('skips logging when disabled', function () {
    config(['usecase.logging.enabled' => false]);

    $middleware = new LoggerMiddleware();
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->never();
    Log::shouldReceive('info')->never();

    $result = $middleware->handle($request, fn () => 'result');

    expect($result)->toBe('result');
});
