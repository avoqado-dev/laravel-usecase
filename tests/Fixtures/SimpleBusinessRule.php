<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;

final readonly class SimpleBusinessRule implements BusinessRule
{
    public function __construct(
        public string $value,
        public bool $shouldPass = true,
    ) {}

    public function passes(): bool
    {
        return $this->shouldPass;
    }

    public function message(): string
    {
        return "The business rule failed for value: {$this->value}";
    }

    public function code(): string
    {
        return 'simple_business_rule_failed';
    }

    /**
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return [
            'value' => $this->value,
        ];
    }
}
