<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;
use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleBusinessRule;

it('passes when business rule is valid', function () {
    $guards = app(GuardsRules::class);

    $guards->guard(new SimpleBusinessRule('test', true));

    expect(true)->toBeTrue();
});

it('throws exception when business rule fails', function () {
    $guards = app(GuardsRules::class);

    $guards->guard(new SimpleBusinessRule('test', false));
})->throws(BusinessRuleException::class);

it('validates multiple rules', function () {
    $guards = app(GuardsRules::class);

    $guards->guard(
        new SimpleBusinessRule('test1', true),
        new SimpleBusinessRule('test2', true)
    );

    expect(true)->toBeTrue();
});

it('stops at first failing rule', function () {
    $guards = app(GuardsRules::class);

    try {
        $guards->guard(
            new SimpleBusinessRule('test1', false),
            new SimpleBusinessRule('test2', true)
        );

        expect(false)->toBeTrue('Should have thrown exception');
    } catch (BusinessRuleException $e) {
        expect($e->brokenRule())->toBeInstanceOf(SimpleBusinessRule::class)
            ->and($e->brokenRule()->value)->toBe('test1');
    }
});
