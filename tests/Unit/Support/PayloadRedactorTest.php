<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\Support\PayloadRedactor;

it('masks configured keys', function () {
    expect(PayloadRedactor::redact(['password' => 'x', 'name' => 'a']))
        ->toBe(['password' => '********', 'name' => 'a']);
});

it('masks keys regardless of case or camelCase', function () {
    expect(PayloadRedactor::redact(['Password' => 'x', 'PASSWORD' => 'z', 'currentPassword' => 'y']))
        ->toBe(['Password' => '********', 'PASSWORD' => '********', 'currentPassword' => '********']);
});

it('strips configured keys recursively', function () {
    expect(PayloadRedactor::strip(['name' => 'a', 'currentPassword' => 'p', 'user' => ['password' => 'p', 'id' => 1]]))
        ->toBe(['name' => 'a', 'user' => ['id' => 1]]);
});

it('masks nested keys', function () {
    expect(PayloadRedactor::redact(['user' => ['token' => 't', 'id' => 1]]))
        ->toBe(['user' => ['token' => '********', 'id' => 1]]);
});

it('returns data unchanged when no keys are configured', function () {
    config(['usecase.logging.masked_keys' => []]);

    expect(PayloadRedactor::redact(['password' => 'x']))->toBe(['password' => 'x']);
});
