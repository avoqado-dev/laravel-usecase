<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules\Exceptions;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;
use Closure;
use DomainException;

final class BusinessRuleException extends DomainException
{
    private BusinessRule $brokenRule;

    public static function withBroken(BusinessRule $brokenRule): self
    {
        $instance = new self($brokenRule->message());
        $instance->brokenRule = $brokenRule;

        return $instance;
    }

    public function brokenRule(): BusinessRule
    {
        return $this->brokenRule;
    }

    /**
     * @template TReturn
     *
     * @param non-empty-array<class-string<BusinessRule>, Closure(): TReturn> $map
     *
     * @return TReturn|null
     */
    public function match(array $map, mixed $default = null): mixed
    {
        foreach ($map as $type => $func) {
            if ($this->brokenRule instanceof $type) {
                return $func();
            }
        }

        return value($default);
    }
}
