<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\BusinessRules;

use Suhailpallimalil\UseCase\BusinessRules\Contracts\BusinessRule;
use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;
use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;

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
