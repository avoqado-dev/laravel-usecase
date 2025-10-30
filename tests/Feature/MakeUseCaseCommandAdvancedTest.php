<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;

beforeEach(function () {
    $this->files = app(Filesystem::class);
    $this->useCasePath = app_path('UseCases');

    if ($this->files->exists($this->useCasePath)) {
        $this->files->deleteDirectory($this->useCasePath);
    }
});

afterEach(function () {
    if ($this->files->exists($this->useCasePath)) {
        $this->files->deleteDirectory($this->useCasePath);
    }
});

it('prompts for module when not provided', function () {
    $this->artisan('make:usecase', ['name' => 'TestCase'])
        ->expectsQuestion('What is the module name? (e.g., Conversions, Contacts)', 'TestModule')
        ->expectsQuestion('What is the entity name? (e.g., Leads, Users)', 'TestEntity')
        ->assertSuccessful();

    expect($this->files->exists(app_path('UseCases/TestModule/TestEntity/TestCase/TestCase.php')))
        ->toBeTrue();
});

it('generates correct phpdoc in request', function () {
    $this->artisan('make:usecase', [
        'name' => 'GetData',
        '--module' => 'Data',
        '--entity' => 'Record',
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/Data/Record/GetData/GetData.php'));

    expect($content)->toContain('@see GetDataHandler')
        ->and($content)->toContain('@implements Request<mixed>');
});

it('generates handler with guard rules dependency', function () {
    $this->artisan('make:usecase', [
        'name' => 'CreateRecord',
        '--module' => 'Records',
        '--entity' => 'Record',
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/Records/Record/CreateRecord/CreateRecordHandler.php'));

    expect($content)->toContain('private GuardsRules $guardsRules')
        ->and($content)->toContain('public function __construct')
        ->and($content)->toContain('public function handle(Request $request): mixed');
});

it('generates todo comments in handler', function () {
    $this->artisan('make:usecase', [
        'name' => 'ProcessData',
        '--module' => 'Processing',
        '--entity' => 'Data',
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/Processing/Data/ProcessData/ProcessDataHandler.php'));

    expect($content)->toContain('// TODO: Add business rule validation')
        ->and($content)->toContain('// TODO: Implement use case logic');
});

it('generates cache methods with correct signatures', function () {
    $this->artisan('make:usecase', [
        'name' => 'GetCached',
        '--module' => 'Cache',
        '--entity' => 'Item',
        '--cache' => true,
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/Cache/Item/GetCached/GetCached.php'));

    expect($content)->toContain('public function cacheKey(): string')
        ->and($content)->toContain('public function ttl(): DateInterval')
        ->and($content)->toContain("return 'cache_key';")
        ->and($content)->toContain("return new DateInterval('PT1H');")
        ->and($content)->toContain('use DateInterval;');
});

it('generates lock methods with correct signatures', function () {
    $this->artisan('make:usecase', [
        'name' => 'LockedOperation',
        '--module' => 'Locks',
        '--entity' => 'Operation',
        '--lock' => true,
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/Locks/Operation/LockedOperation/LockedOperation.php'));

    expect($content)->toContain('public function lockKey(): string')
        ->and($content)->toContain('public function lockWaitSeconds(): int')
        ->and($content)->toContain("return 'lock_key';")
        ->and($content)->toContain('return 10;');
});

it('shows success message', function () {
    $this->artisan('make:usecase', [
        'name' => 'ShowPaths',
        '--module' => 'Display',
        '--entity' => 'Path',
    ])
        ->expectsOutputToContain('ShowPaths')
        ->assertSuccessful();
});

it('creates nested directories', function () {
    $this->artisan('make:usecase', [
        'name' => 'DeepNested',
        '--module' => 'Level1',
        '--entity' => 'Level2',
    ])->assertSuccessful();

    expect($this->files->isDirectory(app_path('UseCases/Level1/Level2/DeepNested')))
        ->toBeTrue();
});

it('uses proper class naming conventions', function () {
    $this->artisan('make:usecase', [
        'name' => 'snake_case_name',
        '--module' => 'test_module',
        '--entity' => 'test_entity',
    ])->assertSuccessful();

    $content = $this->files->get(app_path('UseCases/TestModule/TestEntity/SnakeCaseName/SnakeCaseName.php'));

    expect($content)->toContain('class SnakeCaseName')
        ->and($content)->toContain('namespace App\UseCases\TestModule\TestEntity\SnakeCaseName');
});
