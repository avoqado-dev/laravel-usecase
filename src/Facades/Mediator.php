<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Facades;

use AvoqadoDev\UseCase\Contracts\Mediator as MediatorContract;
use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Testing\MediatorFake;
use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed dispatch(Request $request, Middleware ...$middlewareStack)
 * @method static MediatorFake fake(string|array<class-string<Request>> $requestsToFake, mixed $response = null)
 *
 * @see \AvoqadoDev\UseCase\Contracts\Mediator
 */
class Mediator extends Facade
{
    /**
     * @param string|array<class-string<Request>> $requestsToFake
     */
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
