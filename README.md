# Laravel Use Case

A lightweight, type-safe implementation of the Use Case pattern for Laravel with built-in business rule validation.

## Features

- **Type-Safe** - Uses PHP 8.2+ generics for return type safety
- **Business Rule Validation** - Separates domain rules from HTTP validation
- **Middleware Pipeline** - Familiar Laravel-style middleware for cross-cutting concerns
- **Zero Dependencies** - Only requires Laravel, no third-party packages
- **Comprehensive Testing Utilities** - Full mocking and assertion capabilities
- **Laravel-Native Integration** - Uses facades, container, events naturally

## Installation

```bash
composer require suhailpallimalil/laravel-usecase
```

The package will auto-register via Laravel's package discovery.

### Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=usecase-config
```

## Quick Start

### Generating Use Cases

The easiest way to create a new use case is using the artisan command:

```bash
# Basic usage
php artisan make:usecase CreateUser --module=Users --entity=User

# With database transaction support
php artisan make:usecase CreateOrder --module=Orders --entity=Order --transaction

# With caching support
php artisan make:usecase GetUserStats --module=Users --entity=User --cache

# With atomic lock support
php artisan make:usecase ProcessPayment --module=Payments --entity=Payment --lock

# Combine multiple features
php artisan make:usecase ComplexOperation --module=Operations --entity=Operation --transaction --cache --lock

# Force overwrite existing files
php artisan make:usecase CreateUser --module=Users --entity=User --force
```

This will generate both the Request and Handler classes in `app/UseCases/{Module}/{Entity}/{UseCaseName}/`.

### Manual Creation

You can also create use cases manually:

### 1. Create a Use Case Request

```php
<?php

namespace App\UseCases\Users\CreateUser;

use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\UsesDatabaseTransaction;

/**
 * @see CreateUserHandler
 * @implements Request<int>
 */
final readonly class CreateUser implements Request, UsesDatabaseTransaction
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}

    public function transactionAttempts(): int
    {
        return 1;
    }
}
```

### 2. Create a Handler

```php
<?php

namespace App\UseCases\Users\CreateUser;

use App\Models\User;
use Suhailpallimalil\UseCase\Contracts\Request;
use Suhailpallimalil\UseCase\Contracts\RequestHandler;
use Suhailpallimalil\UseCase\BusinessRules\Contracts\GuardsRules;

final readonly class CreateUserHandler implements RequestHandler
{
    public function __construct(
        private GuardsRules $guardsRules
    ) {}

    /**
     * @param CreateUser $request
     */
    public function handle(Request $request): int
    {
        $this->guardsRules->guard(
            new EmailMustBeUnique($request->email)
        );

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return $user->id;
    }
}
```

### 3. Dispatch from Controller

```php
<?php

namespace App\Http\Controllers;

use App\UseCases\Users\CreateUser\CreateUser;
use Suhailpallimalil\UseCase\Facades\Mediator;

final class CreateUserController
{
    public function __invoke(CreateUserRequest $request)
    {
        $userId = Mediator::dispatch(new CreateUser(
            name: $request->validated('name'),
            email: $request->validated('email'),
            password: $request->validated('password'),
        ));

        return redirect()->route('users.show', $userId);
    }
}
```

## Business Rules

Business rules represent domain-specific validation that goes beyond simple input validation.

### Creating a Business Rule

```php
<?php

namespace App\Rules;

use App\Models\User;
use Suhailpallimalil\UseCase\BusinessRules\Contracts\BusinessRule;

final readonly class EmailMustBeUnique implements BusinessRule
{
    public function __construct(
        public string $email,
        public ?int $exceptUserId = null
    ) {}

    public function passes(): bool
    {
        return User::query()
            ->where('email', $this->email)
            ->when($this->exceptUserId, fn($q) => $q->where('id', '!=', $this->exceptUserId))
            ->doesntExist();
    }

    public function message(): string
    {
        return 'The email address is already taken.';
    }

    public function code(): string
    {
        return 'email_must_be_unique';
    }

    public function context(): array
    {
        return [
            'email' => $this->email,
        ];
    }
}
```

### Using Business Rules in Handlers

```php
$this->guardsRules->guard(
    new EmailMustBeUnique($request->email),
    new PasswordMustBeStrong($request->password),
    new UserMustBeAdult($request->birthdate)
);
```

## Middleware

The package includes several built-in middleware for common cross-cutting concerns:

### Database Transactions

Automatically wraps your use case in a database transaction:

```php
use Suhailpallimalil\UseCase\Contracts\UsesDatabaseTransaction;

final readonly class CreateUser implements Request, UsesDatabaseTransaction
{
    public function transactionAttempts(): int
    {
        return 1; // Number of retry attempts
    }
}
```

### Caching

Cache the result of your use case:

```php
use Suhailpallimalil\UseCase\Contracts\Cacheable;
use DateInterval;

final readonly class GetUserStats implements Request, Cacheable
{
    public function cacheKey(): string
    {
        return "user_stats_{$this->userId}";
    }

    public function ttl(): DateInterval
    {
        return new DateInterval('PT1H'); // 1 hour
    }
}
```

### Atomic Locks

Prevent concurrent execution of the same use case:

```php
use Suhailpallimalil\UseCase\Contracts\UsesAtomicLock;

final readonly class ProcessPayment implements Request, UsesAtomicLock
{
    public function lockKey(): string
    {
        return "payment_{$this->orderId}";
    }

    public function lockWaitSeconds(): int
    {
        return 10;
    }
}
```

### Read from Write Database

Force read operations to use the write database connection:

```php
use Suhailpallimalil\UseCase\Contracts\ReadsFromWriteDatabase;

final readonly class GetRecentOrder implements Request, ReadsFromWriteDatabase
{
    // No additional methods needed
}
```

## Testing

The package provides comprehensive testing utilities.

### Testing Use Cases

```php
use Suhailpallimalil\UseCase\Facades\Mediator;
use App\UseCases\Users\CreateUser\CreateUser;

it('dispatches create user use case', function () {
    Mediator::fake(CreateUser::class, 123);

    $response = $this->post('/users', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
    ]);

    Mediator::assertDispatched(CreateUser::class, function ($command) {
        return $command->email === 'john@example.com';
    });
});
```

### Testing Business Rules

```php
use Suhailpallimalil\UseCase\Testing\GuardRulesFake;
use App\Rules\EmailMustBeUnique;

it('guards against duplicate emails', function () {
    $guardRulesFake = new GuardRulesFake();
    $handler = new CreateUserHandler($guardRulesFake);

    $handler->handle(new CreateUser(...));

    $guardRulesFake->assertGuarded(function (EmailMustBeUnique $rule) {
        return $rule->email === 'john@example.com';
    });
});
```

### Testing Broken Rules

```php
it('throws exception when email is duplicate', function () {
    $guardRulesFake = new GuardRulesFake();
    $guardRulesFake->withBrokenRule(new EmailMustBeUnique('john@example.com'));

    $handler = new CreateUserHandler($guardRulesFake);

    expect(fn() => $handler->handle(new CreateUser(...)))
        ->toThrow(BusinessRuleException::class);
});
```

## Configuration

### Middleware Order

Customize the global middleware stack in `config/usecase.php`:

```php
'middleware' => [
    \Suhailpallimalil\UseCase\Middleware\ReadFromWriteDatabase::class,
    \Suhailpallimalil\UseCase\Middleware\LoggerMiddleware::class,
    \Suhailpallimalil\UseCase\Middleware\WithAtomicLock::class,
    \Suhailpallimalil\UseCase\Middleware\WithCache::class,
    \Suhailpallimalil\UseCase\Middleware\WithDatabaseTransaction::class,
],
```

### Logging

Control use case execution logging:

```php
'logging' => [
    'enabled' => env('USECASE_LOGGING_ENABLED', true),
    'channel' => env('USECASE_LOG_CHANNEL', null),
],
```

### Business Rule HTTP Status

Customize the HTTP status code for business rule violations:

```php
'business_rule_status_code' => 422,
```

## Advanced Usage

### Pattern Matching on Business Rule Exceptions

```php
try {
    Mediator::dispatch(new CreateUser(...));
} catch (BusinessRuleException $e) {
    return $e->match([
        EmailMustBeUnique::class => fn() => redirect()->back()->with('error', 'Email taken'),
        PasswordMustBeStrong::class => fn() => redirect()->back()->with('error', 'Weak password'),
    ], default: fn() => redirect()->back()->with('error', 'Validation failed'));
}
```

### Ad-hoc Middleware

You can pass additional middleware on a per-dispatch basis:

```php
Mediator::dispatch(
    new GetUserStats($userId),
    new CustomLoggingMiddleware()
);
```

## Why Use This Package?

- **Separation of Concerns** - Business logic is isolated from HTTP layer
- **Type Safety** - Catch errors at compile time with generics
- **Testability** - Easy to test handlers in isolation
- **Maintainability** - Clear, predictable structure for business logic
- **Reusability** - Use cases can be called from controllers, jobs, commands, etc.
- **Business-First** - Domain rules are first-class citizens

## License

MIT License - see LICENSE file for details.

## Contributing

Contributions are welcome! Please see CONTRIBUTING.md for details.

## Credits

Created by Suhail Pallimalil
