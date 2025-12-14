<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\RequestHandler;

final class SimpleRequestHandler implements RequestHandler
{
    /**
     * @param SimpleRequest $request
     * @return string
     */
    public function handle(Request $request): string
    {
        return "Handled: {$request->value}";
    }
}
