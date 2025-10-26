<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Testing;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\ReflectsClosures;
use PHPUnit\Framework\Assert;
use Suhailpallimalil\UseCase\Contracts\Mediator;
use Suhailpallimalil\UseCase\Contracts\Middleware;
use Suhailpallimalil\UseCase\Contracts\Request;

final class MediatorFake implements Mediator
{
    use ReflectsClosures;

    private readonly Mediator $mediator;

    /**
     * @var array<class-string, mixed>
     */
    private array $requestsToFake = [];

    /**
     * @var array<class-string, object>
     */
    private array $requests = [];

    /**
     * @var Middleware[]
     */
    private array $middlewareStack = [];

    public function __construct(Mediator $mediator)
    {
        $this->mediator = $mediator;
    }

    /**
     * @param  class-string<Request>|class-string<Request>[]|array<class-string<Request>, mixed>  $request
     * @return $this
     */
    public function fake(string|array $request, mixed $response = null): self
    {
        if (is_array($request)) {
            foreach ($request as $req => $res) {
                if (is_int($req)) {
                    $this->requestsToFake[$res] = null;

                    continue;
                }

                $this->requestsToFake[$req] = $res;
            }

            return $this;
        }

        $this->requestsToFake[$request] = $response;

        return $this;
    }

    public function dispatch(Request $request, Middleware ...$middlewareStack): mixed
    {
        if ($this->shouldFakeRequest($request)) {
            $this->requests[$request::class][] = $request;
            $this->middlewareStack[$request::class] = $middlewareStack;

            if (is_callable($this->requestsToFake[$request::class])) {
                return $this->requestsToFake[$request::class]($request);
            }

            return $this->requestsToFake[$request::class];
        }

        return $this->mediator->dispatch($request);
    }

    public function assertDispatched(Closure|string $request, ?callable $callback = null): void
    {
        if ($request instanceof Closure) {
            [$request, $callback] = [$this->firstClosureParameterType($request), $request];
        }

        Assert::assertTrue(
            $this->getDispatchedRequests($request, $callback)->count() > 0,
            "The expected [{$request}] request was not dispatched."
        );
    }

    public function assertDispatchedThroughMiddlewareStack(string $request, Middleware ...$middlewareStack): void
    {
        Assert::assertEquals(
            $middlewareStack,
            $this->middlewareStack[$request],
            "The expected [{$request}] request was not piped through the expected middleware stack."
        );
    }

    public function assertDispatchedTimes(string $request, int $times = 1): void
    {
        $count = $this->getDispatchedRequests($request)->count();

        Assert::assertSame(
            expected: $times,
            actual: $count,
            message: "The expected [{$request}] request was dispatched {$count} times instead of {$times} times."
        );
    }

    /**
     * @param  class-string|callable(Request):bool  $request
     */
    public function assertNotDispatched(string|callable $request): void
    {
        if ($request instanceof Closure) {
            [$request, $callback] = [$this->firstClosureParameterType($request), $request];
        }

        Assert::assertTrue(
            $this->getDispatchedRequests($request, $callback ?? null)->count() === 0,
            "The expected [{$request}] request was dispatched."
        );
    }

    private function getDispatchedRequests(string $request, ?callable $callback = null): Collection
    {
        $callback = $callback ?: static fn (): bool => true;

        return collect($this->requests[$request] ?? [])->filter(static fn ($request) => $callback($request));
    }

    private function shouldFakeRequest(Request $request): bool
    {
        return array_key_exists($request::class, $this->requestsToFake);
    }
}
