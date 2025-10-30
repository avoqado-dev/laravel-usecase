<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase;

use Illuminate\Support\ServiceProvider;
use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;
use Suhailpallimalil\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use Suhailpallimalil\UseCase\BusinessRules\GuardRules;
use Suhailpallimalil\UseCase\Console\MakeUseCaseCommand;
use Suhailpallimalil\UseCase\Contracts\Mediator as MediatorContract;
use Suhailpallimalil\UseCase\Mediator\Mediator;

class UseCaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/usecase.php', 'usecase');

        $this->app->singleton(MediatorContract::class, function ($app) {
            $middlewareClasses = config('usecase.middleware', []);
            $middleware = array_map(
                fn ($class) => $app->make($class),
                $middlewareClasses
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
                __DIR__.'/../config/usecase.php' => config_path('usecase.php'),
            ], 'usecase-config');

            $this->commands([
                MakeUseCaseCommand::class,
            ]);
        }
    }

    protected function registerExceptionHandler(): void
    {
        if (! $this->app->bound('exceptions')) {
            return;
        }

        $handler = $this->app->make('exceptions');

        if (! method_exists($handler, 'renderable')) {
            return;
        }

        $handler->renderable(function (BusinessRuleException $e) {
            $response = [
                'message' => $e->getMessage(),
                'errors' => ['business_rule' => [$e->getMessage()]],
            ];

            if (method_exists($e->brokenRule(), 'context')) {
                $response['context'] = $e->brokenRule()->context();
            }

            return response()->json(
                $response,
                config('usecase.business_rule_status_code', 422)
            );
        });
    }
}
