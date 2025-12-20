<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Tests\Fixtures;

use AvoqadoDev\UseCase\Contracts\Request;

/**
 * @implements Request<string>
 */
final readonly class SimpleRequest implements Request
{
    public function __construct(
        public string $value,
    ) {}
}
