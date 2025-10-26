<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Mediator;

use Closure;
use Psr\Container\ContainerInterface;
use Suhailpallimalil\UseCase\Contracts\Mediator as MediatorContract;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;

final class Mediator implements MediatorContract
{
    private readonly Closure $middlewareChain;

    public function __construct(
        private readonly ContainerInterface $container,
        Middleware ...$middlewareStack
    ) {
        $this->middlewareChain = $this->createExecutionChain(
            $middlewareStack,
            fn (Request $request) => $this->container->get($request::class.'Handler')->handle($request)
        );
    }

    public function dispatch(Request $request, Middleware ...$middlewareStack): mixed
    {
        return ($this->createExecutionChain($middlewareStack, $this->middlewareChain))($request);
    }

    private function createExecutionChain(array $middlewareStack, ?Closure $lastCallable = null): Closure
    {
        return array_reduce(
            $middlewareStack,
            static fn (Closure $chain, Middleware $middleware): Closure => static fn (Request $request) => $middleware->handle(
                $request,
                $chain
            ),
            $lastCallable ?? static fn () => null
        );
    }
}
