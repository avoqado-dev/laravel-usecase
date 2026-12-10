<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;
use AvoqadoDev\UseCase\BusinessRules\Contracts\HasStatusCode;

final readonly class ForbiddenBusinessRule implements BusinessRule, HasStatusCode
{
    public function passes(): bool
    {
        return false;
    }

    public function message(): string
    {
        return 'You are not a member of this company.';
    }

    public function code(): string
    {
        return 'forbidden_rule';
    }

    /**
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return ['user_id' => 42];
    }

    public function statusCode(): int
    {
        return 403;
    }
}
