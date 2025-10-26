<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Tests\Fixtures;

use Suhailpallimalil\UseCase\Contracts\Request;

/**
 * @implements Request<string>
 */
final readonly class SimpleRequest implements Request
{
    public function __construct(
        public string $value
    ) {}
}
