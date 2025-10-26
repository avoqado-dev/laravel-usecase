<?php

declare(strict_types=1);

namespace Suhailpallimalil\UseCase\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Suhailpallimalil\UseCase\UseCaseServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            UseCaseServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        config()->set('database.default', 'testing');
        config()->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
