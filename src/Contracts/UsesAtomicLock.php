<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Contracts;

interface UsesAtomicLock
{
    public function lockKey(): string;

    public function lockWaitSeconds(): int;
}
