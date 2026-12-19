# Changelog

All notable changes to `laravel-usecase` will be documented in this file.

## [2.0.1] - 2026-12-19

### Fixed
- Business rule exceptions are now rendered by the package.
  - v2.0.0 looked up the exception handler under an `exceptions` container binding, which Laravel 12/13 do not register, so the package never rendered them.
  - Uncaught broken rules fell through to Laravel's default `500 Server Error`.
  - The renderer now hooks into `Illuminate\Contracts\Debug\ExceptionHandler`.
  - A `renderable` for `BusinessRuleException` that your app registers itself (in `bootstrap/app.php` or a custom handler) still takes precedence.
- Requests that expect JSON get the rule's status (default `422`) with `message`, `code` and `errors.business_rule`.
- Form submissions that don't expect JSON are redirected back, like validation errors:
  - the message is under the `business_rule` error key, so Blade's `@error` and Inertia forms show it
  - old input is flashed without the masked keys
- Page loads (GET, HEAD) that don't expect JSON render the app's HTTP error page for the rule's status, as `abort()` would.
- Set `'render' => 'json'` to always return JSON.

### Security
- The rule's `context()` is excluded from JSON error responses unless `'expose_context' => true`.
- `LoggerMiddleware` masks the values of `logging.masked_keys` in logged payloads.
  - The default keys are `password`, `password_confirmation`, `current_password`, `token` and `secret`.
  - Matching ignores case, and also covers `JsonSerializable` payloads and nested arrays.
- `LoggerMiddleware` failure logs no longer include the raw exception message or `context()`.
  - They log the exception class, plus the rule's `code` and `message` for business rule failures.
  - Note: Laravel's own exception handler still reports exceptions such as `QueryException` with their SQL bindings. Handle that in your app, for example with `dontReport` or a custom `report()`.

### Added
- `HasStatusCode` contract for per-rule status codes (JSON responses and page-load errors), for example 403 for permission rules. Other rules keep using `business_rule_status_code`.
- Config keys `render`, `expose_context` and `logging.masked_keys`.

## [2.0.0] - 2026-05-08

### Removed
- **Breaking:** Laravel 11 support. Minimum supported Laravel version is now 12. Stay on `v1.x` if you are still on Laravel 11.

### Added
- Laravel 13 support. `illuminate/*` constraints are now `^12.0|^13.0`.
  - PHP minimum stays `^8.2`; Composer resolves Laravel 13 only on PHP 8.3+.

### Changed
- `orchestra/testbench` bumped to `^10.0|^11.0`.
- `pestphp/pest` and `pestphp/pest-plugin-laravel` bumped to `^3.0|^4.0`.
- CI matrix expanded to PHP 8.2/8.3/8.4 × Laravel 12/13.

## [1.0.0] - 2025-12-14

### Added
- Initial release
- Core mediator pattern implementation
- Business rule validation system
- Built-in middleware (transactions, caching, locks, logging)
- Testing utilities (MediatorFake, GuardRulesFake)
- Comprehensive documentation
