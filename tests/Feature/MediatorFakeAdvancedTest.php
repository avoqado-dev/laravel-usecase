<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\Facades\Mediator;
use Suhailpallimalil\UseCase\Middleware\LoggerMiddleware;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequest;
use Suhailpallimalil\UseCase\Tests\Fixtures\TransactionalRequest;

it('can fake multiple request types at once', function () {
    Mediator::fake([
        SimpleRequest::class => 'simple-result',
        TransactionalRequest::class => 'transactional-result',
    ]);

    $result1 = Mediator::dispatch(new SimpleRequest('test1'));
    $result2 = Mediator::dispatch(new TransactionalRequest('test2'));

    expect($result1)->toBe('simple-result')
        ->and($result2)->toBe('transactional-result');
});

it('tracks middleware stack for faked requests', function () {
    Mediator::fake(SimpleRequest::class);

    $middleware = new LoggerMiddleware;

    Mediator::dispatch(new SimpleRequest('test'), $middleware);

    Mediator::assertDispatchedThroughMiddlewareStack(
        SimpleRequest::class,
        $middleware
    );
});

it('can assert using closure type hint', function () {
    Mediator::fake(SimpleRequest::class);

    Mediator::dispatch(new SimpleRequest('specific'));

    Mediator::assertDispatched(function (SimpleRequest $request) {
        return $request->value === 'specific';
    });
});

it('can assert not dispatched using closure', function () {
    Mediator::fake([SimpleRequest::class, TransactionalRequest::class]);

    Mediator::dispatch(new SimpleRequest('test'));

    Mediator::assertNotDispatched(function (TransactionalRequest $request) {
        return true;
    });
});

it('handles null response from fake', function () {
    Mediator::fake([
        SimpleRequest::class,
    ]);

    $result = Mediator::dispatch(new SimpleRequest('test'));

    expect($result)->toBeNull();
});

it('dispatches through real mediator when not faked', function () {
    $this->app->bind(
        \Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequestHandler::class,
        fn () => new \Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequestHandler
    );

    Mediator::fake(TransactionalRequest::class);

    // This should go through real mediator
    $result = Mediator::dispatch(new SimpleRequest('real'));

    expect($result)->toBe('Handled: real');
});
