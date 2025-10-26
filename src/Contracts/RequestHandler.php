<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Contracts;

interface RequestHandler
{
    /**
     * @template TResponse
     *
     * @param  Request<TResponse>  $request
     * @return TResponse
     */
    public function handle(Request $request);
}
