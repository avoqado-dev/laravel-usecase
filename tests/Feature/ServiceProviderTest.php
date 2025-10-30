<?php

declare(strict_types=1);

use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;
use Suhailpallimalil\UseCase\Contracts\Mediator;

it('registers mediator in container', function () {
    $mediator = app(Mediator::class);

    expect($mediator)->toBeInstanceOf(Mediator::class);
});

it('registers guard rules in container', function () {
    $guards = app(GuardsRules::class);

    expect($guards)->toBeInstanceOf(GuardsRules::class);
});

it('provides config values', function () {
    expect(config('usecase'))->toBeArray()
        ->and(config('usecase.middleware'))->toBeArray()
        ->and(config('usecase.business_rule_status_code'))->toBe(422);
});

it('configures business rule exception handling', function () {
    expect(config('usecase.business_rule_status_code'))->toBe(422);
});

it('has make:usecase command registered', function () {
    $commands = Artisan::all();

    expect($commands)->toHaveKey('make:usecase');
});
