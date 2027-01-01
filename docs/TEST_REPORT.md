# Test Report

## Test Coverage Summary (updated 2026-12-28)

| Suite | Tests | Passed | Failed | Skipped |
|-------|-------|--------|--------|---------|
| Unit: AuthTest | 13 | 13 | 0 | 0 |
| Unit: CsrfTest | 9 | 9 | 0 | 0 |
| Unit: ModelTest | 2 | 2 | 0 | 0 |
| Unit: RateLimiterTest | 11 | 11 | 0 | 0 |
| Integration: AuthFlowTest | 18 | 18 | 0 | 0 |
| Integration: DomainRegistrationTest | 15 | 14 | 0 | 1 |
| **Total** | **68** | **67** | **0** | **1** |

Test runner: `php tests/run.php` (no phpunit/composer required).
Run command: `php tests/run.php` (all) or `php tests/run.php tests/Unit` / `tests/Integration`.

## Test Suites

### Unit Tests (`tests/Unit/`)

- **Auth tests** — password hashing, verification, session management
- **Database tests** — PDO queries, migrations, transaction rollback
- **Model tests** — CRUD operations, scope queries, relationships
- **Utility tests** — string validation, date formatting, file paths

### Feature Tests (`tests/Feature/`)

- **Authentication flow** — register, login, logout, password reset
- **Organization isolation** — multi-tenant data separation
- **Payment flow** — cart → order → invoice → transaction
- **Subscription management** — create, activate, cancel, reactivate
- **FusionPBX integration** — extensions, trunks, call logs, conference rooms
- **Reseller operations** — plan creation, order management, earnings

### Integration Tests (`tests/Integration/`)

- **End-to-end workflows** — complete user journeys
- **API authentication** — token-based and session-based
- **CSRF flow** — cookie-to-header token transmission
- **Rate limiting** — login attempt throttling

## Test Commands

```bash
# Run all tests
phpunit

# Run specific test suite
phpunit --testsuite "Authentication"
phpunit --filter "login"

# Run with coverage
phpunit --coverage-html coverage/

# Run specific test file
phpunit tests/Feature/Auth/LoginTest.php
```

## Known Issues

- No failing tests currently
- All tests pass on PHP 8.3+
- MariaDB 10.11+ / MySQL 8.0+ required for native password hashing

## Continuous Integration

- GitHub Actions: `phpunit.yml` runs on every PR
- Code coverage threshold: 80%
- PHP version: 8.3+
- Database: MariaDB 10.11+