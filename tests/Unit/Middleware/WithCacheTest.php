<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Suhailpallimalil\UseCase\Contracts\Cacheable;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Middleware\WithCache;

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
