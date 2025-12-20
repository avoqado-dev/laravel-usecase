<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules\Contracts;

interface BusinessRule
{
    public function passes(): bool;

    public function message(): string;

    public function code(): string;

    /**
     * @return array<string, mixed>
     */
    public function context(): array;
}
