<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\Contracts\Mediator;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequest;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequestHandler;

beforeEach(function () {
    $this->app->bind(SimpleRequestHandler::class, fn () => new SimpleRequestHandler());
});

it('dispatches a request to its handler', function () {
    $mediator = app(Mediator::class);

    $result = $mediator->dispatch(new SimpleRequest('test'));

    expect($result)->toBe('Handled: test');
});

it('resolves handler from container using naming convention', function () {
    $mediator = app(Mediator::class);

    $result = $mediator->dispatch(new SimpleRequest('value'));

    expect($result)->toBeString()
        ->and($result)->toContain('value');
});

it('returns the result from the handler', function () {
    $mediator = app(Mediator::class);

    $result = $mediator->dispatch(new SimpleRequest('test-data'));

    expect($result)->toBe('Handled: test-data');
});
