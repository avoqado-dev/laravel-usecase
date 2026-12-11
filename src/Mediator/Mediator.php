<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Mediator;

use AvoqadoDev\UseCase\Contracts\Mediator as MediatorContract;
use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use Closure;
use Psr\Container\ContainerInterface;

final class Mediator implements MediatorContract
{
    private readonly Closure $middlewareChain;

    public function __construct(
        private readonly ContainerInterface $container,
        Middleware ...$middlewareStack,
    ) {
        $this->middlewareChain = $this->createExecutionChain(
            $middlewareStack,
            fn (Request $request) => $this->container->get($request::class . 'Handler')->handle($request),
        );
    }

    public function dispatch(Request $request, Middleware ...$middlewareStack): mixed
    {
        return ($this->createExecutionChain($middlewareStack, $this->middlewareChain))($request);
    }

    /**
     * @param array<array-key, Middleware> $middlewareStack
     */
    private function createExecutionChain(array $middlewareStack, ?Closure $lastCallable = null): Closure
    {
        return array_reduce(
            $middlewareStack,
            static fn (Closure $chain, Middleware $middleware): Closure => static fn (Request $request) => $middleware->handle(
                $request,
                $chain,
            ),
            $lastCallable ?? static fn () => null,
        );
    }
}
