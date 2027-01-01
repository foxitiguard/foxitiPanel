# Security Policy

## Overview

FoxitiPortal follows OWASP security principles to protect user data and ensure a secure hosting/billing platform. This policy outlines the security measures implemented and requirements for developers.

## Authentication Security

### Password Hashing

- All passwords are hashed using Argon2id
- Minimum 16 character salt generated via `random_bytes()` per password
- Memory cost: 64 MiB, Time cost: 3 iterations, Parallelism: 2 threads
- Password verification uses `password_verify()` constant-time comparison

### Session Security

- Session regeneration after login via `session_regenerateid(true)`
- Secure cookie flag: `session.cookie_secure=1`
- HttpOnly flag: `session.cookie_httponly=1`
- SameSite lax by default, strict for admin routes
- Maximum session duration: 48 hours
- Inactive timeout: 30 minutes

### CSRF Protection

- CSRF tokens generated via `Csrf::token()` (bin2hex of 32 random bytes)
- Token stored in hidden form fields and cookie
- Verification using `hash_equals()` for timing-safe comparison
- Tokens expire after 2 hours
- All POST/PUT/DELETE requests require valid CSRF token
- AJAX requests include token in `X-CSRF-TOKEN` header

## Input Validation

### XSS Prevention

- All output is HTML-escaped using `htmlspecialchars()` with ENT_QUOTES
- User-generated content stored in database is sanitized on retrieval
- Template engine auto-escaping enabled
- JavaScript contexts use JSON encoding: `json_encode()`

### SQL Injection Prevention

- All queries use PDO prepared statements with `emulate_prepares=false`
- Never concatenate user input into SQL queries
- Use named placeholders (`:field`) for readability
- Whitelist validation for dropdown/select values
- Limit result sets with `LIMIT` clause

### Input Sanitization

- Trim whitespace from all input
- Validate email format with `filter_var($email, FILTER_VALIDATE_EMAIL)`
- Validate numeric IDs and prices
- Maximum string lengths enforced at DB and application layer
- File upload extensions whitelisted: `.jpg, .png, .gif, .pdf, .doc, .docx`

## Rate Limiting

### Authentication Rate Limiting

- Maximum 5 login attempts per 15 minutes per IP
- Progressive delays between attempts
- Temporary IP ban after 10 failed attempts (24 hours)
- Rate limit headers returned: `X-RateLimit-Limit`, `X-RateLimit-Remaining`, `X-RateLimit-Reset`

### General API Rate Limiting

- 100 requests per 15 minutes per authenticated user
- 1000 requests per 15 minutes per IP
- Headers: `X-RateLimit-User-Limit`, `X-RateLimit-User-Remaining`

## Error Handling

### Logging

- All errors logged to `storage/logs/{date}.php`
- Error contexts encoded as JSON (no sensitive data)
- Log levels: `debug`, `info`, `notice`, `warning`, `error`, `critical`, `alert`, `emergency`
- Fatal errors captured in shutdown function

### User-Friendly Errors

- Generic error messages shown to end users
- Detailed errors only visible in development mode
- 404 and 500 pages match application design
- No stack traces in production

## Tenant Isolation

### Organization Isolation

- All queries include `organization_id` filter unless public data
- Middleware checks organization membership on every protected route
- Row-level security via application layer (not DB triggers)
- Admin users can switch between organizations they manage

### Data Separation

- Organizations cannot view other organizations' data
- Users bounded to their organization's subscriptions, invoices, etc.
- Global reports filter by accessible organizations only

## Secure Configuration

### Environment Variables

- Required: `APP_KEY` (32-byte random), `APP_ENV`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
- Optional: `MAIL_HOST`, `MAIL_PORT`, `MAIL_USER`, `MAIL_PASS`, `AWS_KEY`, `AWS_SECRET`
- All secrets excluded from version control via `.env.example`
- Default `.env` has secure random values

### HTTPS Enforcement

- `FORCE_HTTPS=true` in production
- HSTS header: `max-age=31536000; includeSubDomains; preload`
- Redirect HTTP to HTTPS via .htaccess or Nginx config
- Valid SSL certificate from trusted CA

## Dependency Security

### Composer Dependencies

- `composer.json` requires PHP >=8.3
- Regular security updates via `composer update`
- `composer.lock` committed to version control
- Dependencies reviewed for known vulnerabilities

### Vulnerability Scanning

- `composer audit` run before releases
- Dependabot auto-updates enabled (if applicable)
- Critical vulnerabilities patched within 7 days

## Security Headers

All responses include:

```
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'
```

## Incident Response

### Security Issues

1. Report security issues to security@foxitportal.com
2. Response within 48 hours for critical issues
3. Patch released within 7 days for critical issues
4. All users notified within 24 hours of patch availability
5. CVE IDs assigned for significant vulnerabilities

### Emergency Procedures

- Disable compromised feature via configuration
- Rotate affected secrets (API keys, passwords)
- Force password reset for affected accounts
- Preserve logs for forensic analysis