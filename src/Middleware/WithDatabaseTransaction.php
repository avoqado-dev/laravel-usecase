<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\UsesDatabaseTransaction;

final class WithDatabaseTransaction implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        return $request instanceof UsesDatabaseTransaction
            ? DB::transaction(static fn () => $next($request), $request->transactionAttempts())
            : $next($request);
    }
}
