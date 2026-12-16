<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\BusinessRules\Exceptions;

use AvoqadoDev\UseCase\BusinessRules\Contracts\BusinessRule;
use AvoqadoDev\UseCase\BusinessRules\Contracts\HasStatusCode;
use AvoqadoDev\UseCase\Support\PayloadRedactor;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class BusinessRuleExceptionRenderer
{
    public const ERROR_KEY = 'business_rule';

    public function __construct(
        private readonly ExceptionHandler $handler,
    ) {}

    public function render(BusinessRuleException $e, Request $request): Response
    {
        if ($this->shouldRenderJson($request)) {
            return $this->toJson($e);
        }

        if (in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $this->toHttpError($e, $request);
        }

        return $this->toRedirect($e, $request);
    }

    private function shouldRenderJson(Request $request): bool
    {
        return config('usecase.render', 'auto') === 'json' || $request->expectsJson();
    }

    private function toJson(BusinessRuleException $e): JsonResponse
    {
        $rule = $e->brokenRule();

        $body = [
            'message' => $e->getMessage(),
            'code' => $rule->code(),
            'errors' => [self::ERROR_KEY => [$e->getMessage()]],
        ];

        if (config('usecase.expose_context', false) === true) {
            $body['context'] = $rule->context();
        }

        return response()->json($body, $this->statusFor($rule));
    }

    /**
     * Page loads have no form to return to (and "back" may be the same URL), so
     * render what abort($status, $message) would: the app's own error page for
     * that status, whether a Blade view, an Inertia error page or Laravel's default.
     */
    private function toHttpError(BusinessRuleException $e, Request $request): Response
    {
        return $this->handler->render(
            $request,
            new HttpException($this->statusFor($e->brokenRule()), $e->getMessage(), $e),
        );
    }

    private function toRedirect(BusinessRuleException $e, Request $request): RedirectResponse
    {
        return back()
            ->withInput(PayloadRedactor::strip($request->input()))
            ->withErrors([self::ERROR_KEY => $e->getMessage()]);
    }

    private function statusFor(BusinessRule $rule): int
    {
        return $rule instanceof HasStatusCode
            ? $rule->statusCode()
            : (int) config('usecase.business_rule_status_code', 422);
    }
}
