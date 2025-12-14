<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Contracts;

interface UsesAtomicLock
{
    public function lockKey(): string;

    public function lockWaitSeconds(): int;
}
