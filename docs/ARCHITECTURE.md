# FoxitiPortal Architecture

## Overview
FoxitiPortal is an independent billing & business management platform (Modular Monolith, PHP 8.3+, MySQL 8+).

## Layers
- `app/Core` — bootstrap, container, router, database, logger, error handler, config
- `app/Services` — business services
- `app/Models` — data models
- `app/Controllers` — HTTP controllers
- `app/Security` — auth, RBAC, CSRF, tenant isolation
- `modules/` — feature modules (hosting, domains, pbx, sms, etc.)
- `plugins/` — third-party extensions
- `themes/` — UI themes
- `public/` — web root
- `database/` — migrations & seeds

## Principles
- Core and business modules are strictly separated.
- Multi-tenant: organization isolation enforced at query + service layers.
- Module SDK with manifest, hooks, events, migrations, permissions.
- No reuse of FOSSBilling/Blesta/WHMCS code.
EOF