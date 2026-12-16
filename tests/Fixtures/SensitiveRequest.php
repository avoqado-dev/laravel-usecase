<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\Contracts\Request;

/**
 * @implements Request<string>
 */
final readonly class SensitiveRequest implements Request
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
