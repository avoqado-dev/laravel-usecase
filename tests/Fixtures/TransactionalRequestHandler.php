<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\RequestHandler;

final class TransactionalRequestHandler implements RequestHandler
{
    /**
     * @param  TransactionalRequest  $request
     */
    public function handle(Request $request): string
    {
        return "Transactional: {$request->value}";
    }
}
