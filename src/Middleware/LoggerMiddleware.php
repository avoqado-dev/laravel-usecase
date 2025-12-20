<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use Closure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use JsonSerializable;
use Throwable;

final class LoggerMiddleware implements Middleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (! config('usecase.logging.enabled', true)) {
            return $next($request);
        }

        $logger = $this->getLogger();
        $classBaseName = class_basename($request::class);

        $logger->withContext([
            'request' => $this->dotSeparatedSnakeCaseClassName($request::class),
        ]);

        $logger->info('Request received: ' . $classBaseName, [
            'payload' => $this->toPayload($request),
        ]);

        try {
            $response = $next($request);
        } catch (Throwable $e) {
            $logger->error('Request failed: ' . $classBaseName, [
                'exception' => [
                    'message' => $e->getMessage(),
                    'context' => method_exists($e, 'context') ? $e->context() : [],
                ],
            ]);

            throw $e;
        }

        $logger->info('Request succeeded: ' . $classBaseName);

        return $response;
    }

    private function getLogger(): mixed
    {
        $channel = config('usecase.logging.channel');

        return $channel ? Log::channel($channel) : Log::getFacadeRoot();
    }

    /**
     * @return array<string, mixed>
     */
    private function toPayload(Request $request): array
    {
        return $request instanceof JsonSerializable
            ? $request->jsonSerialize()
            : $this->normalize($request);
    }

    /**
     * @return array<string, mixed>
     */
    private function normalize(Request $request): array
    {
        $vars = get_object_vars($request);
        $normalized = [];

        foreach ($vars as $key => $value) {
            $normalized[Str::snake($key)] = $value;
        }

        return $normalized;
    }

    private function dotSeparatedSnakeCaseClassName(string $className): string
    {
        $parts = explode('\\', $className);
        $snakeCaseParts = array_map(fn (string $part): string => Str::snake($part), $parts);

        return implode('.', $snakeCaseParts);
    }
}
