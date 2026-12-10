# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [1.2.0] - 2026-12-10

### Added

- Opt-in `idempotency:required` middleware for keyed requests that need a resolved scope.
- Operation-specific queue keys derived from a scoped HTTP request.
- Opt-in raw-body fingerprinting for endpoints such as webhooks.

### Fixed

- Preserve zero-valued response bodies on replay and skip storing streamed responses.
- Skip job completion records when a job releases itself for retry or marks itself failed.
- Align stored response header types with Symfony's response headers.

## [1.1.0] - 2026-11-08

### Added

- Per-client key scoping (`scope` config). Keys are stored in their owner's namespace, so two clients that send the same `Idempotency-Key` never see each other's stored response. `"user"` scopes by authenticated user (model class + id), `null` keeps keys global, and any class implementing the new `IdempotencyScopeResolver` contract can scope by tenant, API client, or anything else

- Job-level idempotency via `JobIdempotencyMiddleware` (`new JobIdempotencyMiddleware(key: ...)` in a job's `middleware()` method), protecting queued job side effects from duplication on retry-after-partial-success and at-least-once queue redelivery — cases Laravel's built-in `ShouldBeUnique`/`WithoutOverlapping` don't cover, since those only prevent concurrent duplicate dispatch
- `JobIdempotencyStore` contract with array, cache, redis, and database drivers, matching the existing HTTP store drivers
- `IdempotencyContext::current()` bridges an HTTP request's idempotency key into jobs it dispatches, so both layers can share one identity
- `Idempotency-Replayed` response header indicating whether a response was replayed or freshly executed (configurable via `replay_header`)
- Configurable HTTP method scope for the middleware, defaulting to `POST`, `PUT`, `PATCH`, `DELETE` (`methods` config)
- Idempotency key length validation (`key_max_length` config), rejected with a `400 Bad Request`
- `idempotency-migrations` publish group, matching the installation instructions in the README

### Changed

- **Keys are now scoped to the authenticated user by default** (`'scope' => 'user'`). Previously a key was global, so a client reusing another client's key could be replayed that client's response. Records stored before upgrading are not found under the scoped key, so a retry that straddles the upgrade executes once more. Set `'scope' => null` to keep v1.0 behaviour

### Fixed

- The database stores now save a record's own `created_at` instead of the time it was written. `created_at` wasn't fillable, so it was silently dropped and Eloquent set it to "now"
- `IdempotencyManager` is no longer resolved as a singleton, preventing a shared, mutable lock instance from leaking lock state between concurrent requests handled by the same worker (e.g. under Octane)
- `CacheIdempotencyLock` now tracks each acquired lock independently instead of a single mutable slot, so releasing one key can no longer release a different key's lock
- `IdempotencyConflictException` now renders as a `409 Conflict` JSON response instead of surfacing as an uncaught exception
- Failing to acquire the idempotency lock now throws `IdempotencyLockConflictException`, rendered as `409 Conflict`, instead of a generic `RuntimeException`

### Removed

- Unused `RedisConnectionFactory` contract

## [1.0.0] - 2026-07-25

### Added

- HTTP Idempotency middleware
- Configurable storage drivers
    - Cache
    - Array
    - Redis
    - Database
- Atomic request locking
- Request fingerprinting
- Response replay
- Expiration handling
- Conflict detection
- Database migration
- Prune command
- Extensive test suite
- GitHub Actions CI
- PHPStan
- Laravel Pint
- Rector

## [0.1.0] - 2026-07-22

### Added

- Idempotency middleware for Laravel applications
- Request fingerprinting using SHA-256
- Response replay support
- Idempotency conflict detection
- Cache-based response storage
- Cache-based locking
- Configurable idempotency header and expiration
- Extension points through contracts

