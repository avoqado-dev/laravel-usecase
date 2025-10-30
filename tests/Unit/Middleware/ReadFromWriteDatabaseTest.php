<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Suhailpallimalil\UseCase\Contracts\ReadsFromWriteDatabase as ReadsFromWriteDatabaseContract;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Middleware\ReadFromWriteDatabase;

it('uses write connection for read operations when implemented', function () {
    $middleware = new ReadFromWriteDatabase;

    $request = new class implements ReadsFromWriteDatabaseContract, Request {};

    DB::shouldReceive('useWriteConnectionWhenReading')
        ->once()
        ->with(true);

    $result = $middleware->handle($request, fn () => 'result');

    expect($result)->toBe('result');
});

it('does not change connection for normal requests', function () {
    $middleware = new ReadFromWriteDatabase;

    $request = new class implements Request {};

    DB::shouldReceive('useWriteConnectionWhenReading')->never();

    $result = $middleware->handle($request, fn () => 'result');

    expect($result)->toBe('result');
});
