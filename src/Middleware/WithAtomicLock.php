<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\UsesAtomicLock;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

final class WithAtomicLock implements Middleware
{
    /**
     * @throws LockTimeoutException
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (! $request instanceof UsesAtomicLock) {
            return $next($request);
        }

        return Cache::lock($request->lockKey(), $request->lockWaitSeconds())
            ->block($request->lockWaitSeconds(), static fn () => $next($request));
    }
}
