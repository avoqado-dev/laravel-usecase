<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\Facades\Mediator;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequest;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleRequestHandler;

beforeEach(function () {
    $this->app->bind(SimpleRequestHandler::class, fn () => new SimpleRequestHandler());
});

it('executes use case end-to-end', function () {
    $result = Mediator::dispatch(new SimpleRequest('end-to-end'));

    expect($result)->toBe('Handled: end-to-end');
});

it('resolves handlers from container', function () {
    $mockHandler = new class implements \Suhailpallimalil\UseCase\Contracts\RequestHandler
    {
        public function handle(\Suhailpallimalil\UseCase\Contracts\Request $request): string
        {
            return 'custom-handler';
        }
    };

    $this->app->bind(SimpleRequestHandler::class, fn () => $mockHandler);

    $result = Mediator::dispatch(new SimpleRequest('test'));

    expect($result)->toBe('custom-handler');
});

it('passes request data to handler', function () {
    $result = Mediator::dispatch(new SimpleRequest('data-check'));

    expect($result)->toContain('data-check');
});
