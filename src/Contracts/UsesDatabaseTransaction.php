<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Contracts;

interface UsesDatabaseTransaction extends Request
{
    /**
     * @return int<1, max>
     */
    public function transactionAttempts(): int;
}
