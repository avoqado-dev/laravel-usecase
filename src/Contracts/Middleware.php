<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Contracts;

use Closure;

interface Middleware
{
    public function handle(Request $request, Closure $next): mixed;
}
