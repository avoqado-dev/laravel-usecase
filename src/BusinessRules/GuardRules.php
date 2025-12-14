<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;
use AvoqadoDev\UseCase\BusinessRules\Contracts\GuardsRules;
use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;

final class GuardRules implements GuardsRules
{
    public function guard(BusinessRule ...$rules): void
    {
        foreach ($rules as $rule) {
            if (! $rule->passes()) {
                throw BusinessRuleException::withBroken($rule);
            }
        }
    }
}
