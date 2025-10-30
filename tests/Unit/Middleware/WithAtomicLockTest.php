<?php

declare(strict_types=1);

use Illuminate\Cache\Lock;
use Illuminate\Support\Facades\Cache;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\UsesAtomicLock;
use Suhailpallimalil\UseCase\Middleware\WithAtomicLock;

it('acquires lock for lockable requests', function () {
    $middleware = new WithAtomicLock;

    $request = new class implements Request, UsesAtomicLock
    {
        public function lockKey(): string
        {
            return 'test-lock';
        }

        public function lockWaitSeconds(): int
        {
            return 10;
        }
    };

    $lock = Mockery::mock(Lock::class);
    $lock->shouldReceive('block')
        ->once()
        ->withArgs(function ($seconds, $callback) {
            return $seconds === 10 && is_callable($callback);
        })
        ->andReturnUsing(function ($seconds, $callback) {
            return $callback();
        });

    Cache::shouldReceive('lock')
        ->once()
        ->with('test-lock', 10)
        ->andReturn($lock);

    $result = $middleware->handle($request, fn () => 'locked-result');

    expect($result)->toBe('locked-result');
});

it('does not acquire lock for non-lockable requests', function () {
    $middleware = new WithAtomicLock;

    $request = new class implements Request {};

    Cache::shouldReceive('lock')->never();

    $result = $middleware->handle($request, fn () => 'original-result');

    expect($result)->toBe('original-result');
});
