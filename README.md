# FoxitiPortal

FoxitiPortal is an independent billing, hosting and business-management platform. It combines a public marketing/landing site, a multi-tenant client portal, an admin panel and a set of business modules (products, orders, invoices, payments, subscriptions, hosting/VPS/domains/DNS, PBX, SMS, and the **FoxitiMember** digital membership card generator) behind a session-based authentication layer with CSRF protection and organization-scoped RBAC.

![FoxitiPortal logo](public/assets/img/logo.png)

## Tech stack

- **Language**: PHP 8.3 (no framework; custom MVC under `app/`)
- **Database**: MySQL / MariaDB via PDO (utf8mb4)
- **Frontend**: Bootstrap 5, custom Bootstrap-5-based admin theme (dark-navy sidebar `#111318`, red accent `#E31E24`)
- **Autoloading**: PSR-4 `FoxitiPortal\` → `app/` via Composer
- **Card generation**: PHP GD + a native PDF 1.4 writer (embedded Arial TTF), no PDF library dependency
- **QR codes**: `api.qrserver.com` (no PII encoded — only a verification token)
- **Tests**: plain PHP harness under `tests/` (run with `php tests/run.php`)

## Requirements

- PHP 8.3+ with extensions: `pdo`, `pdo_mysql`, `gd`, `mbstring`, `fileinfo`
- MySQL 8 / MariaDB 10.5+
- Composer
- A web server pointing its document root at `public/` (Apache/Nginx) — `public/index.php` is the single entry point

## Installation

```bash
git clone https://github.com/foxitiguard/foxitiPanel.git
cd foxitiPanel
composer install
cp config/database.php.example config/database.php   # then edit credentials
# Run migrations 001-021 in order against your database (SQL files under
# database/migrations/, with apply_migration_0xx.php runners for 010-021)
```

Point your web server's document root at `public/` and make sure `storage/` and `public/assets/` are writable.

## Project layout

```
app/            Core, Controllers, Models, Security, Middleware
config/         app.php, database.php, modules.php
database/       SQL migrations 001-021
docs/           Architecture, roadmap, security policy, test report
public/         Entry point + assets (css, js, img)
resources/views/ View templates (admin, client, staff, membership, landing)
routes/         web.php route table
storage/        logs, cache, uploads
tests/          Unit + integration tests
themes/         default theme (app.php layout + theme.json)
```

## Features

- **Authentication & RBAC**: session-based login (Argon2id), CSRF tokens, multi-tenant organization scoping, permission slugs per module.
- **Client portal**: dashboard, profile, orders, invoices, payments, subscriptions.
- **Products / Orders / Billing**: cart → order → invoice → payment, recurring billing.
- **Hosting / VPS / Domains / DNS**: plans, provisioning, DNS records, registrars.
- **Reseller plans**, **PBX (FusionPBX)**, **SMS queue/templates**, **KYC**, **Tickets**.
- **FoxitiMember — Digital Membership Card Generator** (see below).

## FoxitiMember module

Integrated inside the portal (not a separate app). Routes live under `/admin/membership/*` (admin) and `/membership/verify/*` (public).

### Highlights

- **Membership categories** CRUD with benefits, pricing, validity period.
- **Member management** CRUD with auto-generated member IDs, photo upload, renewal, and status lifecycle (`active`, `expired`, `suspended`, `cancelled`).
- **Digital CR80 card** generation at 85.60 × 53.98 mm / 300 DPI equivalent, 3 mm bleed, print-safe margins, Foxitiguard branding (dark red `#E31E24`, dark navy `#111318`, gold `#fbbf24`, white).
- **Secure QR verification**: verification URL carries only a revocable token — no PII is encoded. Public verification shows status, name, member ID, category and validity dates only. Endpoints rate-limited at 30 req/min per IP. Token revocation/regeneration supported.
- **NFC** registration and verification.
- **Partner offers & redemptions** tracking.
- **Bulk import** (CSV/Excel) with field mapping, duplicate detection, validation, bulk card PDF generation, ZIP download and failed-row error logging.
- **Admin dashboard** with stats and verification logs; all admin mutations are written to the existing `audit_logs` table.

### Permissions

16 `membership.*` permission slugs are seeded by migration `021` (`INSERT IGNORE`), e.g. `membership.members.manage`, `membership.cards.generate`, `membership.import.manage`, `membership.verification.view`.

## Database migrations

Migrations `001`–`021` live in `database/` plus `apply_migration_0xx.php` runners at the project root. Run them in order against your database before first use.

## Testing

```bash
php tests/run.php
```

Current suite: **88 passed, 0 failed, 1 skipped** (the skip is a domain-registration persistence check that requires a seeded registrar).

## Panel preview

The admin panel (dark-navy sidebar, red accent) with the FoxitiMember dashboard — stat cards, recent members table and a CR80 card preview:

![FoxitiPortal admin panel preview](docs/panel-preview.svg)

## Security

See [docs/SECURITY_POLICY.md](docs/SECURITY_POLICY.md). Highlights: Argon2id password hashing, CSRF tokens on all state-changing requests, organization-scoped queries, parameterized SQL, rate-limited public verification endpoints, audit logging of admin mutations, no PII in QR payloads.

## License

Proprietary — FoxitiGuard. All rights reserved.
