<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Contracts;

interface RequestHandler
{
    /**
     * @template TResponse
     *
     * @param Request<TResponse> $request
     *
     * @return TResponse
     */
    public function handle(Request $request);
}
