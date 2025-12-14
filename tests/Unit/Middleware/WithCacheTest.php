<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\Contracts\Cacheable;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Middleware\WithCache;
use Illuminate\Support\Facades\Cache;

it('caches cacheable requests', function () {
    $middleware = new WithCache;

    $request = new class implements Cacheable, Request
    {
        public function cacheKey(): string
        {
            return 'test-key';
        }

        public function ttl(): DateInterval
        {
            return new DateInterval('PT1H');
        }
    };

    Cache::shouldReceive('remember')
        ->once()
        ->withArgs(function ($key, $ttl, $callback) {
            return $key === 'test-key' && $ttl instanceof DateInterval;
        })
        ->andReturn('cached-result');

    $result = $middleware->handle($request, fn () => 'original-result');

    expect($result)->toBe('cached-result');
});

it('does not cache non-cacheable requests', function () {
    $middleware = new WithCache;

    $request = new class implements Request {};

    Cache::shouldReceive('remember')->never();

    $result = $middleware->handle($request, fn () => 'original-result');

    expect($result)->toBe('original-result');
});
