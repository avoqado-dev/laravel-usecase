<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\BusinessRules\Contracts;

use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;

interface GuardsRules
{
    /**
     * @throws BusinessRuleException
     */
    public function guard(BusinessRule ...$rules): void;
}
