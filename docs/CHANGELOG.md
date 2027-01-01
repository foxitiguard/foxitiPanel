# Changelog

All notable changes to FoxitiPortal will be documented in this file.

## Format

This project adheres to [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Phase 8 FusionPBX Integration:
  - Migration 008 with 9 new tables (extensions, trunks, call logs, ring groups, IVR menus, conference rooms, etc.)
  - FusionPBX model with CRUD methods
  - ClientPortalController extended with PBX management methods
  - Route registrations for /pbx/* endpoints
  - Admin view templates: pbx_dashboard, pbx_extensions, pbx_trunks, pbx_call_logs

### Changed
- Improved organization isolation across all models and controllers
- Enhanced CSRF token flow with cookie-based session persistence
- Consistent BIGINT UNSIGNED types across all foreign key references

### Fixed
- Stray EOF markers in PHP files (Auth.php, Csrf.php, Rbac.php, etc.)
- PDO DSN charset and dbname parameters
- Foreign key constraint errors from inconsistent types
- MariaDB connection auth_gssapi_client error

## [1.0.0] - 2026-12-27

### Added
- Initial project structure from scratch
- Phase 0-7 completion:
  - Core bootstrap (Application, Config, Container, Database, Logger, ErrorHandler, Router, View)
  - Authentication system (session-based, Argon2id hashing, CSRF protection)
  - Multi-tenant organization-based RBAC
  - Client portal and admin panel
  - Product, Order & Billing Engine (Cart → Order → Invoice → Payment)
  - Recurring Billing & Subscription Management
  - Hosting, VPS, Domain & DNS
  - Reseller Plan Integration
- Reference web UI files
- Database migrations 001-008
- Models: Product, Cart, Invoice, Transaction, Subscription, Reseller, FusionPBX
- Controllers: Auth, Product, Cart, Invoice, Transaction, Subscription, ClientPortal
- Views: all client dashboard templates + admin layouts
- Bootstrap 5 frontend with fixed sidebar, responsive layout
- Color palette: Primary Red #E31E24, Primary Black #111318
- Security policy, test report, module system documentation

## [0.1.0] - 2026-12-01

### Added
- Project initialization
- Empty workspace setup
- Reference web UI files copied
- Initial architecture decisions documented