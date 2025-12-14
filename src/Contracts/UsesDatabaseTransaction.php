<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Contracts;

interface UsesDatabaseTransaction extends Request
{
    /**
     * @return int<1, max>
     */
    public function transactionAttempts(): int;
}
