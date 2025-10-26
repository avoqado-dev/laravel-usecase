<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use Suhailpallimalil\UseCase\Tests\Fixtures\SimpleBusinessRule;

it('creates exception with broken rule', function () {
    $rule = new SimpleBusinessRule('test', false);

    $exception = BusinessRuleException::withBroken($rule);

    expect($exception)->toBeInstanceOf(BusinessRuleException::class)
        ->and($exception->getMessage())->toBe($rule->message())
        ->and($exception->brokenRule())->toBe($rule);
});

it('returns broken rule', function () {
    $rule = new SimpleBusinessRule('test-value', false);
    $exception = BusinessRuleException::withBroken($rule);

    $brokenRule = $exception->brokenRule();

    expect($brokenRule)->toBe($rule)
        ->and($brokenRule->value)->toBe('test-value');
});

it('supports pattern matching', function () {
    $rule = new SimpleBusinessRule('test', false);
    $exception = BusinessRuleException::withBroken($rule);

    $result = $exception->match([
        SimpleBusinessRule::class => fn () => 'matched',
    ]);

    expect($result)->toBe('matched');
});

it('returns default when no match found', function () {
    $rule = new SimpleBusinessRule('test', false);
    $exception = BusinessRuleException::withBroken($rule);

    $result = $exception->match([
        'NonExistentRule' => fn () => 'matched',
    ], default: 'default-value');

    expect($result)->toBe('default-value');
});
