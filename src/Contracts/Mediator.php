<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Contracts;

interface Mediator
{
    /**
     * @template TResponse
     *
     * @param  Request<TResponse>  $request
     * @return TResponse
     */
    public function dispatch(Request $request, Middleware ...$middlewareStack): mixed;
}
