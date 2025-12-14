<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\ReadsFromWriteDatabase as ReadsFromWriteDatabaseContract;
use AvoqadoDev\UseCase\Contracts\Request;
use Closure;
use Illuminate\Support\Facades\DB;

final class ReadFromWriteDatabase implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if ($request instanceof ReadsFromWriteDatabaseContract) {
            DB::useWriteConnectionWhenReading(true);
        }

        return $next($request);
    }
}
