<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\Facades\Mediator;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequest;

it('fakes request dispatch', function () {
    Mediator::fake(SimpleRequest::class, 'faked-result');

    $result = Mediator::dispatch(new SimpleRequest('test'));

    expect($result)->toBe('faked-result');
});

it('asserts request was dispatched', function () {
    Mediator::fake(SimpleRequest::class);

    Mediator::dispatch(new SimpleRequest('test'));

    Mediator::assertDispatched(SimpleRequest::class);
});

it('asserts request was dispatched with callback', function () {
    Mediator::fake(SimpleRequest::class);

    Mediator::dispatch(new SimpleRequest('specific-value'));

    Mediator::assertDispatched(SimpleRequest::class, function ($request) {
        return $request->value === 'specific-value';
    });
});

it('asserts request was not dispatched', function () {
    Mediator::fake(SimpleRequest::class);

    Mediator::assertNotDispatched(SimpleRequest::class);
});

it('asserts request was dispatched specific number of times', function () {
    Mediator::fake(SimpleRequest::class);

    Mediator::dispatch(new SimpleRequest('test1'));
    Mediator::dispatch(new SimpleRequest('test2'));

    Mediator::assertDispatchedTimes(SimpleRequest::class, 2);
});

it('can fake multiple requests', function () {
    Mediator::fake([
        SimpleRequest::class => 'result1',
    ]);

    $result = Mediator::dispatch(new SimpleRequest('test'));

    expect($result)->toBe('result1');
});

it('supports callable fake responses', function () {
    Mediator::fake(SimpleRequest::class, function ($request) {
        return "Custom: {$request->value}";
    });

    $result = Mediator::dispatch(new SimpleRequest('test'));

    expect($result)->toBe('Custom: test');
});
