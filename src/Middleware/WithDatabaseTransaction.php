<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\UsesDatabaseTransaction;
use Closure;
use Illuminate\Support\Facades\DB;

final class WithDatabaseTransaction implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        return $request instanceof UsesDatabaseTransaction
            ? DB::transaction(static fn () => $next($request), $request->transactionAttempts())
            : $next($request);
    }
}
