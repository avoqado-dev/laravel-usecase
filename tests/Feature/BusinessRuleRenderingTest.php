<?php

declare(strict_types=1);

use AvoqadoDev\UseCase\BusinessRules\Exceptions\BusinessRuleException;
use AvoqadoDev\UseCase\Tests\Fixtures\ForbiddenBusinessRule;
use AvoqadoDev\UseCase\Tests\Fixtures\SimpleBusinessRule;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\getJson;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

use Symfony\Component\HttpKernel\Exception\HttpException;

beforeEach(function () {
    Route::middleware('web')->group(function () {
        Route::post('/simple', fn () => throw BusinessRuleException::withBroken(new SimpleBusinessRule('v', false)));
        Route::post('/forbidden', fn () => throw BusinessRuleException::withBroken(new ForbiddenBusinessRule));
        Route::get('/simple-page', fn () => throw BusinessRuleException::withBroken(new SimpleBusinessRule('v', false)));
        Route::get('/forbidden-page', fn () => throw BusinessRuleException::withBroken(new ForbiddenBusinessRule));
    });
});

it('returns json with code and without context for json requests', function () {
    postJson('/simple')
        ->assertStatus(422)
        ->assertExactJson([
            'message' => 'The business rule failed for value: v',
            'code' => 'simple_business_rule_failed',
            'errors' => ['business_rule' => ['The business rule failed for value: v']],
        ]);
});

it('exposes context when the flag is on', function () {
    config(['usecase.expose_context' => true]);

    postJson('/simple')->assertJsonPath('context.value', 'v');
});

it('uses the status code of a rule implementing HasStatusCode', function () {
    postJson('/forbidden')
        ->assertStatus(403)
        ->assertJsonPath('code', 'forbidden_rule')
        ->assertJsonMissingPath('context');
});

it('falls back to the configured default status code', function () {
    config(['usecase.business_rule_status_code' => 409]);

    postJson('/simple')->assertStatus(409);
});

it('redirects form requests back with the error and without masked input', function () {
    from('/form')
        ->post('/simple', [
            'name' => 'a',
            'password' => 'p',
            'token' => 't',
            'currentPassword' => 'c',
            'user' => ['password' => 'p', 'id' => '1'],
        ])
        ->assertRedirect('/form')
        ->assertSessionHasErrors(['business_rule' => 'The business rule failed for value: v']);

    expect(session()->getOldInput())->toBe(['name' => 'a', 'user' => ['id' => '1']]);
});

it('redirects inertia requests', function () {
    from('/form')
        ->post('/simple', [], [
            'X-Inertia' => 'true',
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'text/html, application/xhtml+xml',
        ])
        ->assertRedirect('/form')
        ->assertSessionHasErrors('business_rule');
});

it('returns json for ajax requests accepting any content type', function () {
    post('/simple', [], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => '*/*'])
        ->assertStatus(422)
        ->assertJsonPath('code', 'simple_business_rule_failed');
});

it('always returns json when render is set to json', function () {
    config(['usecase.render' => 'json']);

    post('/simple')
        ->assertStatus(422)
        ->assertJsonPath('code', 'simple_business_rule_failed');
});

it('redirects rules with a status code instead of using that status', function () {
    from('/form')
        ->post('/forbidden')
        ->assertStatus(302)
        ->assertSessionHasErrors(['business_rule' => 'You are not a member of this company.']);
});

it('redirects on routes without the session middleware instead of failing', function () {
    Route::post('/stateless', fn () => throw BusinessRuleException::withBroken(new SimpleBusinessRule('v', false)));

    from('/form')->post('/stateless')->assertRedirect('/form');
});

it('lets a renderable registered by the application take precedence', function () {
    app()->singleton(ExceptionHandler::class, AppHandlerWithOwnRenderable::class);
    app()->forgetInstance(ExceptionHandler::class);

    postJson('/simple')->assertStatus(418)->assertJson(['handled_by' => 'app']);
});

it('renders an http error with the rule status for page loads', function () {
    from('/previous')->get('/forbidden-page')
        ->assertStatus(403)
        ->assertSessionMissing('errors');
});

it('renders an http error with the default status for page loads of rules without a status', function () {
    get('/simple-page')->assertStatus(422);
});

it('passes the rule message to the application http error rendering', function () {
    app()->singleton(ExceptionHandler::class, AppHandlerWithHttpErrorPage::class);
    app()->forgetInstance(ExceptionHandler::class);

    get('/forbidden-page')
        ->assertStatus(403)
        ->assertJson(['page' => 'Error', 'status' => 403, 'message' => 'You are not a member of this company.']);
});

it('still returns json for page loads that expect json', function () {
    getJson('/forbidden-page')
        ->assertStatus(403)
        ->assertJsonPath('code', 'forbidden_rule');
});

final class AppHandlerWithHttpErrorPage extends Handler
{
    public function register(): void
    {
        // Stands in for an app's own error page, e.g. an Inertia "Error" component.
        $this->renderable(fn (HttpException $e) => response()->json([
            'page' => 'Error',
            'status' => $e->getStatusCode(),
            'message' => $e->getMessage(),
        ], $e->getStatusCode()));
    }
}

final class AppHandlerWithOwnRenderable extends Handler
{
    public function register(): void
    {
        $this->renderable(fn (BusinessRuleException $e) => response()->json(['handled_by' => 'app'], 418));
    }
}
