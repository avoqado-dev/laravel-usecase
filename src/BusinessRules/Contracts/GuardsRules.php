<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules\Contracts;

use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;

interface GuardsRules
{
    /**
     * @throws BusinessRuleException
     */
    public function guard(BusinessRule ...$rules): void;
}
