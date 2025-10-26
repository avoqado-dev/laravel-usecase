<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Tests\Fixtures;

use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\UsesDatabaseTransaction;

/**
 * @implements Request<string>
 */
final readonly class TransactionalRequest implements Request, UsesDatabaseTransaction
{
    public function __construct(
        public string $value
    ) {}

    public function transactionAttempts(): int
    {
        return 1;
    }
}
