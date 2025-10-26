<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use Suhailpallimalil\UseCase\Testing\GuardRulesFake;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleBusinessRule;

it('records guarded rules', function () {
    $fake = new GuardRulesFake();

    $fake->guard(new SimpleBusinessRule('test', true));

    $fake->assertGuarded(function (SimpleBusinessRule $rule) {
        return $rule->value === 'test';
    });
});

it('asserts rule was not guarded', function () {
    $fake = new GuardRulesFake();

    $fake->assertNotGuarded(SimpleBusinessRule::class);
});

it('throws exception for broken rules', function () {
    $fake = new GuardRulesFake();
    $brokenRule = new SimpleBusinessRule('test', false);
    $fake->withBrokenRule($brokenRule);

    expect(fn () => $fake->guard(new SimpleBusinessRule('test', false)))
        ->toThrow(BusinessRuleException::class);
});

it('asserts rule was guarded specific number of times', function () {
    $fake = new GuardRulesFake();

    $fake->guard(
        new SimpleBusinessRule('test1', true),
        new SimpleBusinessRule('test2', true)
    );

    $fake->assertGuardedTimes(SimpleBusinessRule::class, 2);
});

it('allows asserting with string class name', function () {
    $fake = new GuardRulesFake();

    $fake->guard(new SimpleBusinessRule('test', true));

    $fake->assertGuarded(SimpleBusinessRule::class);
});
