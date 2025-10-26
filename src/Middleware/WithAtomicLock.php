<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Middleware;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\UsesAtomicLock;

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
