<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\UsesDatabaseTransaction;

/**
 * @implements Request<string>
 */
final readonly class TransactionalRequest implements Request, UsesDatabaseTransaction
{
    public function __construct(
        public string $value,
    ) {}

    public function transactionAttempts(): int
    {
        return 1;
    }
}
