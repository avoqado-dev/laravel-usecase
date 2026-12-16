<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Middleware;

use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use AvoqadoDev\UseCase\Contracts\Middleware;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Support\PayloadRedactor;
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
                'exception' => $this->exceptionContext($e),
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
     * Only the exception class is logged: raw messages (e.g. a QueryException's SQL
     * with bindings) may contain personal data or secrets. Business rule messages
     * are written for end users, so their code and message are safe to log.
     *
     * @return array<string, string>
     */
    private function exceptionContext(Throwable $e): array
    {
        $context = ['class' => $e::class];

        if ($e instanceof BusinessRuleException) {
            $context['code'] = $e->brokenRule()->code();
            $context['message'] = $e->getMessage();
        }

        return $context;
    }

    /**
     * @return array<array-key, mixed>
     */
    private function toPayload(Request $request): array
    {
        $payload = $request instanceof JsonSerializable
            ? $request->jsonSerialize()
            : $this->normalize($request);

        return PayloadRedactor::redact(is_array($payload) ? $payload : ['value' => $payload]);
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
