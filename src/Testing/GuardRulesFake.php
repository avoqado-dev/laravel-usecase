<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Testing;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;
use AvoqadoDev\UseCase\BusinessRules\Contracts\GuardsRules;
use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use Closure;
use Illuminate\Support\Traits\ReflectsClosures;
use PHPUnit\Framework\Assert;

final class GuardRulesFake implements GuardsRules
{
    use ReflectsClosures;

    /**
     * @var BusinessRule[]
     */
    private array $guardedRules = [];

    /**
     * @var BusinessRule[]
     */
    private array $brokenRules = [];

    public function withBrokenRule(BusinessRule $rule): self
    {
        $this->brokenRules[$rule::class] = $rule;

        return $this;
    }

    public function guard(BusinessRule ...$rules): void
    {
        foreach ($rules as $rule) {
            if (array_key_exists($rule::class, $this->brokenRules)) {
                throw BusinessRuleException::withBroken($rule);
            }

            $this->guardedRules[] = $rule;
        }
    }

    public function assertGuarded(Closure|string $ruleClass, ?callable $callback = null): void
    {
        $matching = $this->guardedRulesMatching($ruleClass, $callback);

        Assert::assertTrue(
            count($matching) > 0,
            sprintf(
                'The expected [%s] business rule was not guarded.',
                is_string($ruleClass) ? $ruleClass : 'callback',
            ),
        );
    }

    public function assertNotGuarded(callable|string $ruleClass): void
    {
        $matching = $this->guardedRulesMatching($ruleClass);

        Assert::assertCount(
            0,
            $matching,
            sprintf('The unexpected [%s] business rule was guarded.', $ruleClass),
        );
    }

    public function assertGuardedTimes(string $ruleClass, int $times): void
    {
        $matching = $this->guardedRulesMatching($ruleClass);

        Assert::assertCount(
            $times,
            $matching,
            sprintf(
                'Expected [%s] to be guarded %d times, but was guarded %d times.',
                $ruleClass,
                $times,
                count($matching),
            ),
        );
    }

    /**
     * @return array<int, BusinessRule>
     */
    private function guardedRulesMatching(callable|string $ruleClass, ?callable $callback = null): array
    {
        if (is_callable($ruleClass)) {
            $callback = $ruleClass;
            $ruleClass = $this->firstClosureParameterType($ruleClass);
        }

        return array_filter($this->guardedRules, function ($rule) use ($ruleClass, $callback) {
            if ($ruleClass && ! ($rule instanceof $ruleClass)) {
                return false;
            }

            return $callback ? $callback($rule) : true;
        });
    }
}
