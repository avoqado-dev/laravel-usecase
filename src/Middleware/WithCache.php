<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\Contracts\Cacheable;
use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use Closure;
use Illuminate\Support\Facades\Cache;

final class WithCache implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        return $request instanceof Cacheable
            ? Cache::remember($request->cacheKey(), $request->ttl(), static fn () => $next($request))
            : $next($request);
    }
}
