# Module System

## Overview

FoxitiPortal uses a modular monolith architecture where functionality is organized into independent modules that can be enabled or disabled. Each module follows a standardized structure and communicates through a well-defined interface.

## Module Structure

Each module resides in `app/Modules/` and contains:

- **`manifest.php`** — Module metadata (name, version, description, dependencies, enabled/disabled status)
- **`Http/Controllers/`** — Controllers specific to this module
- **`Http/Routes.php`** — Route definitions for this module
- **`Migrations/`** — Database migration files
- **`Models/`** — Eloquent or PDO models
- **`Resources/`** — Views, assets, and language files
- **`ModuleServiceProvider.php`** — Registration hook called during bootstrap

## Manifest Example

```php
<?php

return [
    'name' => 'Reseller',
    'version' => '1.0.0',
    'description' => 'Reseller management and earnings tracking',
    'author' => 'FoxitiPortal',
    'prefix' => 'reseller',
    'dependencies' => [],

    'hooks' => [
        'pre_auth' => [],
        'post_login' => [],
        'pre_route' => [],
    ],

    'events' => [
        'user.registered',
        'order.created',
        'invoice.paid',
    ],
];
```

## Hook System

Modules can register hooks that execute at specific points in the application lifecycle:

| Hook | Description |
|------|-------------|
| `pre_auth` | Runs before authentication check |
| `post_login` | Runs after successful login |
| `pre_route` | Runs before route dispatch |
| `order.created` | Runs when a new order is created |
| `invoice.paid` | Runs when an invoice is marked paid |

## Events

Modules can publish events that other modules or the core can listen to:

- `user.registered` — Fired when a new user/organization is registered
- `order.created` — Fired when an order is created
- `invoice.paid` — Fired when an invoice payment is completed
- `subscription.activated` — Fired when a subscription is activated
- `subscription.cancelled` — Fired when a subscription is cancelled

## Service Container Integration

Modules register services with the DI container during the `pre_auth` hook:

```php
// In ModuleServiceProvider::register()
Container::set('reseller.service', new ResellerService());
```

## Permission Integration

Modules extend the RBAC system by defining permissions in their manifest:

```php
'permissions' => [
    'reseller.manage',
    'reseller.view',
    'reseller.create_plan',
    'reseller.create_order',
],
```

These are automatically joined to the `permissions` table during migration execution.

## Configuration

Module configuration is stored in `config/{module_name}.php` and loaded via `Config::load()`. Modules can define default configuration:

```php
// config/reseller.php
return [
    'allowed_countries' => ['BD', 'US', 'CA'],
    'commission_rate' => 0.10,
];
```

## Adding a New Module

1. Create directory structure under `app/Modules/`
2. Create `manifest.php` with metadata
3. Create initial migration for module-specific tables
4. Register the module in `config/modules.php` (or auto-discover)
5. Add route definitions in `Http/Routes.php`
6. Create controllers and views
7. Register hooks and events as needed

## Best Practices

- Keep modules self-contained — avoid cross-module database queries when possible
- Use the service container for all dependencies
- Follow the existing coding standards and naming conventions
- Write unit tests for module-specific functionality
- Document module APIs in the module's README