# Dependency Licenses

## Overview

This project depends on several open-source libraries and frameworks. This document lists all third-party dependencies, their licenses, and attribution requirements.

## Core Dependencies

### PHP 8.3+

- **License**: PHP License 3.0
- **Details**: Language runtime. No attribution required beyond retaining this notice.

### Composer

- **License**: MIT License
- **Details**: Dependency manager for PHP. See `composer.json` for version details.

### Bootstrap 5

- **License**: MIT License
- **Details**: Frontend framework used for the UI. Copyright 2011-2024 Twitter, Inc.
- **Attribution**: Included in `resources/views/layouts/app.php` header.

### Font Awesome (via CDN)

- **License**: MIT License
- **Details**: Icon library. Version 6.5.0 used.
- **Attribution**: Loaded from CDN — no direct file inclusion.

### jQuery

- **License**: MIT License
- **Details**: Occasionally used for AJAX interactions in views.
- **Version**: 3.7.1

## Database Dependencies

### MariaDB / MySQL PDO

- **License**: GPL 2.0 (or commercial license)
- **Details**: Database server. Used via PHP PDO extension.
- **Notes**: Application code is independent; only the DB driver is used.

### PHP PDO Extension

- **License**: PHP License
- **Details**: Database abstraction layer. Included with PHP.

## Security Dependencies

### Argon2id Password Hashing

- **License**: Public Domain
- **Details**: Built into PHP 8.3+ via `password_hash()` and `password_verify()`.
- **Notes**: No external dependency; native PHP functionality.

## Development & Testing

### PHPUnit

- **License**: BSD License 3-Clause
- **Details**: Testing framework used for unit and feature tests.
- **Details**: See `composer.json` for version.

### .gitignore

- **License**: MIT License
- **Details**: Standard git ignore patterns.
- **Patterns**: Excludes `vendor/`, `reference/`, `storage/`, `*.tmp`

## License Compliance

### Obligations

- All third-party code retains its original license header
- No GPL-licensed code is distributed as part of the application source
- MariaDB/MySQL is used as a runtime dependency only; application code is MIT/BSD compatible
- Attribution notices preserved in views and layout files

### Restrictions

- Do not relicense third-party code under different terms
- Do not remove copyright notices or license texts
- Commercial use of the application is permitted under the project's own license