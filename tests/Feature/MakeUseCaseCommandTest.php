<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;

beforeEach(function () {
    $this->files = app(Filesystem::class);
    $this->useCasePath = app_path('UseCases');

    // Clean up any existing test files
    if ($this->files->exists($this->useCasePath)) {
        $this->files->deleteDirectory($this->useCasePath);
    }
});

afterEach(function () {
    // Clean up after tests
    if ($this->files->exists($this->useCasePath)) {
        $this->files->deleteDirectory($this->useCasePath);
    }
});

it('creates use case request and handler files', function () {
    $this->artisan('make:usecase', [
        'name' => 'CreateUser',
        '--module' => 'Users',
        '--entity' => 'User',
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Users/User/CreateUser/CreateUser.php');
    $handlerPath = app_path('UseCases/Users/User/CreateUser/CreateUserHandler.php');

    expect($this->files->exists($requestPath))->toBeTrue()
        ->and($this->files->exists($handlerPath))->toBeTrue();
});

it('generates request with correct namespace', function () {
    $this->artisan('make:usecase', [
        'name' => 'CreateLead',
        '--module' => 'Conversions',
        '--entity' => 'Leads',
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Conversions/Leads/CreateLead/CreateLead.php');
    $content = $this->files->get($requestPath);

    expect($content)->toContain('namespace App\UseCases\Conversions\Leads\CreateLead;')
        ->and($content)->toContain('class CreateLead implements Request');
});

it('generates handler with correct namespace', function () {
    $this->artisan('make:usecase', [
        'name' => 'UpdateUser',
        '--module' => 'Users',
        '--entity' => 'User',
    ])->assertSuccessful();

    $handlerPath = app_path('UseCases/Users/User/UpdateUser/UpdateUserHandler.php');
    $content = $this->files->get($handlerPath);

    expect($content)->toContain('namespace App\UseCases\Users\User\UpdateUser;')
        ->and($content)->toContain('class UpdateUserHandler implements RequestHandler')
        ->and($content)->toContain('use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;');
});

it('adds transaction support when flag is provided', function () {
    $this->artisan('make:usecase', [
        'name' => 'CreateOrder',
        '--module' => 'Orders',
        '--entity' => 'Order',
        '--transaction' => true,
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Orders/Order/CreateOrder/CreateOrder.php');
    $content = $this->files->get($requestPath);

    expect($content)->toContain('UsesDatabaseTransaction')
        ->and($content)->toContain('public function transactionAttempts(): int');
});

it('adds cache support when flag is provided', function () {
    $this->artisan('make:usecase', [
        'name' => 'GetUserStats',
        '--module' => 'Users',
        '--entity' => 'User',
        '--cache' => true,
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Users/User/GetUserStats/GetUserStats.php');
    $content = $this->files->get($requestPath);

    expect($content)->toContain('Cacheable')
        ->and($content)->toContain('public function cacheKey(): string')
        ->and($content)->toContain('public function ttl(): DateInterval');
});

it('adds lock support when flag is provided', function () {
    $this->artisan('make:usecase', [
        'name' => 'ProcessPayment',
        '--module' => 'Payments',
        '--entity' => 'Payment',
        '--lock' => true,
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Payments/Payment/ProcessPayment/ProcessPayment.php');
    $content = $this->files->get($requestPath);

    expect($content)->toContain('UsesAtomicLock')
        ->and($content)->toContain('public function lockKey(): string')
        ->and($content)->toContain('public function lockWaitSeconds(): int');
});

it('can add multiple interfaces at once', function () {
    $this->artisan('make:usecase', [
        'name' => 'ComplexOperation',
        '--module' => 'Operations',
        '--entity' => 'Operation',
        '--transaction' => true,
        '--cache' => true,
        '--lock' => true,
    ])->assertSuccessful();

    $requestPath = app_path('UseCases/Operations/Operation/ComplexOperation/ComplexOperation.php');
    $content = $this->files->get($requestPath);

    expect($content)->toContain('UsesDatabaseTransaction')
        ->and($content)->toContain('Cacheable')
        ->and($content)->toContain('UsesAtomicLock');
});

it('does not overwrite existing files without force flag', function () {
    // Create the use case first
    $this->artisan('make:usecase', [
        'name' => 'TestCase',
        '--module' => 'Test',
        '--entity' => 'Test',
    ])->assertSuccessful();

    // Try to create again without force
    $this->artisan('make:usecase', [
        'name' => 'TestCase',
        '--module' => 'Test',
        '--entity' => 'Test',
    ])->assertFailed();
});

it('overwrites existing files with force flag', function () {
    // Create the use case first
    $this->artisan('make:usecase', [
        'name' => 'TestCase',
        '--module' => 'Test',
        '--entity' => 'Test',
    ])->assertSuccessful();

    // Create again with force
    $this->artisan('make:usecase', [
        'name' => 'TestCase',
        '--module' => 'Test',
        '--entity' => 'Test',
        '--force' => true,
    ])->assertSuccessful();
});
