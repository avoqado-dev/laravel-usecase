<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Tests\Fixtures;

use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\RequestHandler;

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
