# Blossom Glimmer Backend — Agent Handoff

> Read this file, README.md, and API_REQUIREMENTS.md before changing the backend. Update the relevant documentation in the same PR when contracts, implementation status, or verification results change.

## Current repositories and source of truth

- Frontend: imiantalha/blossom-glimmer — Next.js canonical public website and Customer, Vendor, Admin and Super Admin portals.
- Backend: imiantalha/blossom-glimmer-api — Laravel 12 API, persistence, business rules and server-side authorization.
- Latest reviewed frontend main: 3c6fa6527c7d3168729d29b37c29822e93074b5c.
- Latest reviewed backend main: 0f20ccf29a72c8beea665dbde3d8c9e1d02aa0c9.
- Current follow-up: PR #50 — Harden demo seeder environment boundaries.

The Laravel React dashboard remains a legacy/internal staff portal at the Laravel application origin. Do not delete or silently replace it. Public website DNS belongs on Next.js; NEXT_PUBLIC_API_URL points to Laravel.

## Architecture and engineering rules

- Inspect frontend services, endpoint constants, payload types and consumers before changing API contracts. Do not invent a second contract.
- Keep UI transport in the frontend API/service layer. Laravel owns persistence, pricing, discounts, tax, shipping validation, inventory, order state, financial ledgers and authorization.
- Preserve the shared success/message/data/errors/pagination envelope. Keep pagination metadata stable and deterministic.
- Laravel role, permission, account-active, resource ownership and validation checks are the security boundary. Frontend guards are navigation/UX only.
- Use transactions and idempotency for checkout/payment/refund/payout state changes where appropriate. Never trust client totals or stock.
- Read-only fallback may be used only where explicitly documented. Mutations must never silently return mock success.
- Payment and payout simulations must be labelled as simulations. Never claim real money moved or collect/store card PAN/CVV.
- Keep external provider integration behind explicit contracts/configuration. No real gateway/carrier/email/push calls without approved scope and credentials.
- Work on feature branches and PRs. Never commit directly to main, bypass review, dispatch GitHub Actions, or deploy without separate authorization.
- Never use shared/staging/production databases for local verification. Use disposable local SQLite/SQL Server only.
- Do not claim tests passed unless the exact commands ran and results are available.

## Implemented scope (source-level)

- Public catalog: products, variants, search/filter/sort, categories, brands, vendors/stores, collections, product reviews and server pagination.
- Customer: auth/profile/password, addresses, cart/wishlist and guest merge, checkout/order creation, cancellation, payments simulation, refunds/returns, reviews, notifications/preferences and support tickets.
- Vendor: store/profile, products/variants, inventory, catalog requests, vendor-scoped orders and fulfilment, analytics, review replies, support, finance ledger and payout requests.
- Admin/Super Admin: customer/vendor management, catalog moderation, categories/brands/collections/attributes/tags, orders and per-vendor fulfilment, coupons, shipping methods, refunds/returns, payout review, support, audit logs, reports, settings, roles and permissions.
- Public and large Customer/Vendor/Admin listings use server pagination. Hierarchical category trees and small bounded resources remain unpaginated by design.

See routes/api.php, API_REQUIREMENTS.md, and the frontend repository's docs/API-CONTRACT.md for exact paths and envelopes.

## Payment, shipping and provider boundaries

- Cash on delivery is supported when configured.
- mock_card and mock_wallet are simulation-only methods. Payment intent/transaction state is local; no real charge, provider webhook or wallet transfer occurs.
- Refunds, returns, commissions and payouts are implemented as marketplace state/ledger workflows; payout disbursement is simulated.
- Shipping methods/quotes are database-configured. External carrier booking and live tracking remain pending provider credentials and approval.
- Password reset requires a configured mail transport. Email/push notification delivery is not implemented as a real provider integration.

## Demo fixture safety

Demo catalog, scenario and lifecycle seeders are for disposable local/testing databases only. DatabaseSeeder currently blocks demo fixtures outside those environments. PR #50 adds the same guard to each fixture seeder so directly invoking a seeder cannot bypass the parent guard, even if STOREFRONT_SEED_DEMO_CATALOG=true. Do not run seeders against shared staging or production.

Optional first Super Admin creation requires protected SUPER_ADMIN_EMAIL and SUPER_ADMIN_PASSWORD environment secrets. There are no hard-coded default privileged credentials.

## Recorded local verification — 2 Dec 2026

The README and marketplace tracker record these local results from the preceding verification branches:

- Frontend: npm ci, TypeScript, ESLint (zero warnings), 4 unit tests, production build (71 pages).
- Full-stack browser suite: 18 Playwright scenarios against a locally seeded Laravel API and disposable SQLite database, covering Customer, Vendor, Admin and Super Admin.
- Backend: 67 Laravel tests / 554 assertions; 202 API routes; SQLite migrations/seeding; PHP syntax; Pint on changed PHP files.
- Composer required --ignore-platform-req=ext-mongodb in that environment. Repository-wide Pint still has pre-existing formatting issues in untouched files.
- Four high-severity transitive npm advisories remain in the legacy Prisma 6 toolchain. Forced remediation would require a Prisma 7 major migration and was not applied.
- SQL Server 2022 compatibility was not tested.

The latest frontend PR #59 and backend PR #49 have since been merged into main. The recorded tests are not being represented as a fresh run against the final merge SHAs. Re-run local checks against the current exact main SHAs when a PHP/Node runtime is available. GitHub Actions remain manual-dispatch only and were not dispatched during this review.

## Next actions

1. Review PR #50 and run its regression test plus Pint in a local PHP runtime before merge.
2. Re-run frontend install/typecheck/lint/unit tests/build and the real-API Playwright suite against the exact current main commits.
3. Re-run Laravel tests, route list, PHP lint, Pint and isolated SQLite migrations/seeding.
4. Test SQL Server 2022 using a disposable local instance with the required PHP SQL Server drivers.
5. Resolve the four Prisma 6 transitive npm advisories through a separately planned Prisma 7 migration; do not force a major upgrade in unrelated work.
6. Keep real payment gateway, carrier, email and push integrations as separately approved work requiring credentials.
7. Update this handoff and the completion tracker with exact SHAs, commands, results and remaining blockers.
