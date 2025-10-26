<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Contracts;

use DateInterval;

interface Cacheable
{
    public function cacheKey(): string;

    public function ttl(): DateInterval;
}
