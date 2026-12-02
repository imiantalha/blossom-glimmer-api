# Blossom Glimmer API Requirements and Contract Status

**Frontend:** imiantalha/blossom-glimmer  
**Backend:** imiantalha/blossom-glimmer-api  
**Base path:** /api/v1  
**Success envelope:** { success: true, message, data, pagination? }  
**Error envelope:** { success: false, message, errors }

This is a current contract overview, not a substitute for the authoritative route definitions in routes/api.php or the frontend endpoint registry in lib/api/endpoints.ts. Check both before changing a route.

## Public catalog

| Method + endpoint | Auth | Status / notes |
|---|---|---|
| GET /products, GET /products/{slug} | Public | Implemented; search, filters, sorting, pagination and detail |
| GET /categories, GET /categories/{slug} | Public | Implemented; hierarchy retained, index paginated |
| GET /brands, GET /brands/{slug}, GET /brands/{slug}/products | Public | Implemented; paginated listings |
| GET /vendors, GET /vendors/{slug}, GET /vendors/{slug}/products | Public | Implemented; vendor-scoped public catalog and pagination |
| GET /collections, GET /collections/{slug}, GET /collections/{slug}/products | Public | Implemented; collection listing/products paginated |
| GET /reviews?product_id={id} | Public | Implemented; approved reviews, pagination and product-wide aggregates |
| GET /shipping/methods, GET /payment/methods | Public | Implemented; active/configured methods only |

## Authentication and Customer

| Method + endpoint | Auth | Status / notes |
|---|---|---|
| POST /auth/register, POST /auth/register/vendor, POST /auth/login | Public | Implemented; Sanctum bearer token response |
| POST /auth/logout, GET /auth/me | Authenticated | Implemented |
| POST /auth/forgot-password, POST /auth/reset-password | Public | Implemented; mail transport required |
| PATCH /users/me, PATCH /users/me/password | Authenticated | Implemented |
| GET/POST /users/me/addresses, PATCH/DELETE /users/me/addresses/{id} | Authenticated | Implemented; owner-scoped |
| GET/POST/PATCH/DELETE /cart and /cart/{id} | Customer | Implemented; server pricing and stock checks |
| POST /cart/merge | Customer | Implemented; guest cart merge by product/variant identifiers |
| GET/POST/DELETE /wishlist, POST /wishlist/merge | Customer | Implemented; owner-scoped and paginated |
| POST /shipping/quote, POST /inventory/validate | Customer | Implemented; configured shipping and server inventory validation |
| POST /coupons/validate | Customer | Implemented; server-side coupon rules |
| GET/POST /orders, GET /orders/{id}, POST /orders/{id}/cancel | Customer | Implemented; server-calculated totals, transaction and idempotency |
| POST /payments/intents, POST /payments/intents/{id}/confirm, GET /payments/transactions | Customer | Implemented as simulation only for mock card/wallet; no real charge |
| GET/POST /refunds, GET/POST /returns | Customer | Implemented; ownership, eligibility and state transitions enforced |
| POST /reviews, GET /reviews/mine, PATCH/DELETE /reviews/{id} | Customer | Implemented; delivered-purchase and moderation rules |
| GET/POST /support/tickets, GET /support/tickets/{id}, POST /support/tickets/{id}/messages | Customer | Implemented; customer-owned tickets |
| GET/PATCH /notifications/preferences, GET /notifications, PATCH read, POST read-all | Authenticated | Implemented; per-user preferences and paginated inbox |

## Vendor

| Method + endpoint | Auth | Status / notes |
|---|---|---|
| GET/POST/PATCH /vendor/store, GET /vendor/store/me | Vendor + permission | Implemented; own store only |
| GET/POST /vendor/products, GET/PATCH/DELETE /vendor/products/{id} | Vendor + granular permission | Implemented; owner-scoped |
| GET /vendor/products/options, PATCH /vendor/products/{id}/inventory | Vendor + permission | Implemented |
| GET/POST /vendor/catalog-requests | Vendor + permission | Implemented; approval workflow |
| GET /vendor/orders, GET /vendor/orders/{id}, PATCH /vendor/orders/{orderId}/fulfillment | Vendor + permission | Implemented; per-vendor order-item isolation |
| GET /vendor/analytics, GET /vendor/reviews, PATCH /vendor/reviews/{id}/reply | Vendor + permission | Implemented |
| GET/POST /vendor/support/tickets, ticket detail/reply | Vendor | Implemented; vendor-owned tickets |
| GET /vendor/finance/summary, GET /vendor/finance/ledger, GET/POST /vendor/finance/payouts | Vendor | Implemented; currency-aware ledger and simulated payout request |

## Admin and Super Admin

Admin routes generally accept Admin or Super Admin. Role/permission administration is restricted to Super Admin.

- Dashboard, reports, audit logs, customer directory and user detail/status management.
- Vendor/store listing, detail, approval/suspension and commission management.
- Product moderation and management; categories, brands, attributes, tags, collections and shipping methods.
- Marketplace orders, vendor-specific fulfilment, shipments and tracking snapshots.
- Coupons, simulated payment transactions, refund/return review and vendor payout review/process simulation.
- Support tickets, replies, internal notes and assignment.
- Role and permission CRUD/options, guarded for Super Admin.

Exact method/path definitions and granular permissions are maintained in routes/api.php.

## Pagination rules

- Paginate public product, brand, vendor/store, category index and collection listings/products.
- Paginate Customer orders, wishlist, reviews, returns, refunds and notifications.
- Paginate Vendor products, orders, reviews, support and finance ledger/payout history.
- Paginate Admin customers, products, stores, orders, reviews, support, coupons, payouts, roles/permissions and other large settings lists.
- Preserve category hierarchy/tree responses and small bounded resources where flat pagination would break their semantics.
- Use deterministic secondary ordering for paginated SQL queries.

## Provider and environment boundaries

- Cash on delivery is supported when configured. mock_card and mock_wallet are local simulation methods only.
- No real payment charge, card PAN/CVV, wallet transfer, bank payout, carrier booking, or external tracking synchronization is performed.
- Shipping methods/quotes are database-configured. External carrier integration requires credentials and separate approval.
- Password reset requires mail configuration; real email/push delivery is not part of the local in-app notification workflow.
- Demo fixture seeders are restricted to local/testing. PR #50 adds independent guards to the three fixture seeders so direct invocation cannot bypass the environment boundary.
- Never run migrations, seeders or destructive commands against shared/staging/production databases during development.

## Recorded validation — 2 Dec 2026

The repository README and completion tracker record 67 Laravel tests / 554 assertions, 202 API routes, SQLite migrations/seeding, PHP syntax checks, and Pint passing on changed files. Composer required --ignore-platform-req=ext-mongodb in that environment. SQL Server 2022 was not tested; repository-wide Pint reports pre-existing formatting issues in untouched files.

These are previously recorded local results, not a fresh run against the final post-merge main SHA. Re-run against the current exact main commit before release verification. GitHub Actions are manual-dispatch only and were not dispatched during the current review.
