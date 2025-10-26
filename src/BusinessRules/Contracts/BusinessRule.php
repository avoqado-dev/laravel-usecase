<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\BusinessRules\Contracts;

interface BusinessRule
{
    public function passes(): bool;

    public function message(): string;

    public function code(): string;

    public function context(): array;
}
