<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Suhailpallimalil\UseCase\Contracts\Cacheable;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;

final class WithCache implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        return $request instanceof Cacheable
            ? Cache::remember($request->cacheKey(), $request->ttl(), static fn () => $next($request))
            : $next($request);
    }
}
