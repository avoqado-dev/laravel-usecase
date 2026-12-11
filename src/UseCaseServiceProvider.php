<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase;

use AvoqadoDev\UseCase\BusinessRules\Contracts\GuardsRules;
use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleExceptionRenderer;
use AvoqadoDev\UseCase\BusinessRules\GuardRules;
use AvoqadoDev\UseCase\Console\MakeUseCaseCommand;
use AvoqadoDev\UseCase\Contracts\Mediator as MediatorContract;
use AvoqadoDev\UseCase\Mediator\Mediator;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;

class UseCaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/usecase.php', 'usecase');

        $this->app->singleton(MediatorContract::class, function ($app) {
            $middlewareClasses = config('usecase.middleware', []);
            $middleware = array_map(
                fn ($class) => $app->make($class),
                $middlewareClasses,
            );

            return new Mediator($app, ...$middleware);
        });

        $this->app->singleton(GuardsRules::class, GuardRules::class);

        $this->registerExceptionHandler();
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/usecase.php' => config_path('usecase.php'),
            ], 'usecase-config');

            $this->commands([
                MakeUseCaseCommand::class,
            ]);
        }
    }

    protected function registerExceptionHandler(): void
    {
        // Laravel binds its handler under the ExceptionHandler contract. Hooking in
        // after it resolves also covers handlers that were resolved before us.
        $this->callAfterResolving(ExceptionHandler::class, function (mixed $handler): void {
            if (! is_object($handler) || ! method_exists($handler, 'renderable')) {
                return;
            }

            $handler->renderable(
                fn (BusinessRuleException $e, Request $request) => $this->app
                    ->make(BusinessRuleExceptionRenderer::class)
                    ->render($e, $request),
            );
        });
    }
}
