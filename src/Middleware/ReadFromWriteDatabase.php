<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\ReadsFromWriteDatabase as ReadsFromWriteDatabaseContract;
use Suhailpallimalil\UseCase\Contracts\Request;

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
