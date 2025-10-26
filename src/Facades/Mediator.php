<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Facades;

use Illuminate\Support\Facades\Facade;
use Suhailpallimalil\UseCase\Contracts\Mediator as MediatorContract;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Testing\MediatorFake;

/**
 * @method static mixed dispatch(Request $request, Middleware ...$middlewareStack)
 * @method static MediatorFake fake(string|array $requestsToFake, mixed $response = null)
 *
 * @see \Suhailpallimalil\UseCase\Contracts\Mediator
 */
class Mediator extends Facade
{
    public static function fake(string|array $requestsToFake, mixed $response = null): MediatorFake
    {
        static::swap($fake = new MediatorFake(static::getFacadeRoot()));

        return $fake->fake($requestsToFake, $response);
    }

    protected static function getFacadeAccessor(): string
    {
        return MediatorContract::class;
    }
}
