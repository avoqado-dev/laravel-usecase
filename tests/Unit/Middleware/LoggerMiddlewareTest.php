<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Middleware\LoggerMiddleware;
use AvoqadoDev\UseCase\Tests\Fixtures\SensitiveRequest;
use AvoqadoDev\UseCase\Tests\Fixtures\SimpleBusinessRule;
use AvoqadoDev\UseCase\Tests\Fixtures\SimpleRequest;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    config(['usecase.logging.enabled' => true]);
});

it('logs request received', function () {
    $middleware = new LoggerMiddleware;
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with('Request received: SimpleRequest', Mockery::any());
    Log::shouldReceive('info')
        ->once()
        ->with('Request succeeded: SimpleRequest');

    $middleware->handle($request, fn () => 'result');
});

it('logs request failure', function () {
    $middleware = new LoggerMiddleware;
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with('Request received: SimpleRequest', Mockery::any());
    Log::shouldReceive('error')
        ->once()
        ->with('Request failed: SimpleRequest', Mockery::any());

    try {
        $middleware->handle($request, fn () => throw new Exception('Test error'));
    } catch (Exception $e) {
        expect($e->getMessage())->toBe('Test error');
    }
});

it('skips logging when disabled', function () {
    config(['usecase.logging.enabled' => false]);

    $middleware = new LoggerMiddleware;
    $request = new SimpleRequest('test');

    Log::shouldReceive('withContext')->never();
    Log::shouldReceive('info')->never();

    $result = $middleware->handle($request, fn () => 'result');

    expect($result)->toBe('result');
});

it('masks sensitive keys in a plain request payload', function () {
    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with('Request received: SensitiveRequest', ['payload' => ['email' => 'a@b.c', 'password' => '********']]);
    Log::shouldReceive('info')->once()->with('Request succeeded: SensitiveRequest');

    (new LoggerMiddleware)->handle(new SensitiveRequest('a@b.c', 'secret'), fn () => 'ok');
});

it('masks sensitive keys in a JsonSerializable payload', function () {
    $request = new class implements JsonSerializable, Request
    {
        /**
         * @return array<string, mixed>
         */
        public function jsonSerialize(): array
        {
            return ['token' => 'abc', 'id' => 1];
        }
    };

    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')
        ->once()
        ->with(Mockery::pattern('/^Request received: /'), ['payload' => ['token' => '********', 'id' => 1]]);
    Log::shouldReceive('info')->once();

    (new LoggerMiddleware)->handle($request, fn () => 'ok');
});

it('does not log the raw exception message', function () {
    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')->once();
    Log::shouldReceive('error')
        ->once()
        ->with('Request failed: SimpleRequest', ['exception' => ['class' => RuntimeException::class]]);

    expect(fn () => (new LoggerMiddleware)->handle(
        new SimpleRequest('test'),
        fn () => throw new RuntimeException('insert into users values (secret@x.com)'),
    ))->toThrow(RuntimeException::class);
});

it('logs the rule code and message for a business rule failure', function () {
    Log::shouldReceive('withContext')->once()->andReturnSelf();
    Log::shouldReceive('info')->once();
    Log::shouldReceive('error')
        ->once()
        ->with('Request failed: SimpleRequest', ['exception' => [
            'class' => BusinessRuleException::class,
            'code' => 'simple_business_rule_failed',
            'message' => 'The business rule failed for value: v',
        ]]);

    expect(fn () => (new LoggerMiddleware)->handle(
        new SimpleRequest('test'),
        fn () => throw BusinessRuleException::withBroken(new SimpleBusinessRule('v', false)),
    ))->toThrow(BusinessRuleException::class);
});
