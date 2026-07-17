# X-Laundry — Laundry & Dry Cleaning Management System

A cloud-ready **Laundry Business Management Platform** built on **Laravel 13**,
Blade + **Bootstrap 5**, and **SQLite** (with optional MySQL). The public website
is a fully dynamic CMS reproduction of the *Laun* HTML template, backed by an
admin panel where **every page, section, image, price, and setting is editable
without touching code**, plus a **Sanctum-secured REST API** ready for the
X-Laundry Flutter customer & rider apps.

Designed for the **Nigerian market**: Naira (₦) currency, Paystack/Flutterwave
config, WhatsApp click-to-chat and Call-Now buttons, and offline-payment-ready
architecture.

---

## Tech stack

| Layer     | Choice |
|-----------|--------|
| Framework | Laravel 13 (PHP 8.3) |
| Frontend  | Blade + Bootstrap 5 (original template CSS/JS preserved 1:1) |
| Database  | SQLite by default · MySQL optional |
| Auth      | Session auth (web) + Laravel Sanctum tokens (API) |
| Caching   | Settings & module flags cached; queue/cache drivers configurable |

---

## Quick start

```bash
# 1. Install PHP dependencies
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite is the default; the file is created automatically)
php artisan migrate --seed

# 4. Link storage for uploaded media
php artisan storage:link

# 5. Serve
php artisan serve
```

Visit **http://127.0.0.1:8000**.

### Demo accounts (seeded)

| Role        | Email                    | Password   |
|-------------|--------------------------|------------|
| Super Admin | `admin@xlaundry.com`     | `password` |
| Customer    | `customer@xlaundry.com`  | `password` |
| Rider       | `rider@xlaundry.com`     | `password` |

Admin panel: **`/admin`** · Customer portal: **`/account/dashboard`**

> See [INSTALL.md](INSTALL.md) for shared-hosting (Namecheap), MySQL, and
> production deployment instructions.

---

## What's included

**Dynamic public website** — faithful to the template, fully DB-driven:
Home (15 editable sections), About, Services + details, Pricing, Team + details,
Gallery, FAQ, Blog + details + comments, Contact, Booking, Order Tracking,
Search, Shop (catalog / product / cart / wishlist / checkout), generic CMS pages
(Privacy, Terms, Careers), 404.

**Operational core** — online booking → real **Orders** with a configurable
**16-status workflow**, pricing engine (item totals + pickup/delivery/express
fees + coupons), public order tracking with timeline, customer order history,
admin order management (status, rider assignment, payment), branches, delivery
zones, and a **rider portal**. Status changes fire mail + database notifications.

**Payments & wallet** — Paystack & Flutterwave (with a dev-mock fallback when no
keys are set), offline bank/cash confirmation, customer **wallet** (funding,
pay-from-wallet, transactions), and admin wallet adjustments.

**Loyalty, referrals, subscriptions & reviews** — earn points on completed
orders, redeem to wallet, referral bonuses, recurring subscription plans with a
`subscriptions:renew` command, and moderated order reviews.

**Inventory, CRM, shop & reporting** — stock items/suppliers/movements with
low-stock alerts; CRM leads & complaints; shop products/orders; a reporting
dashboard (revenue, orders, payments, top services) with **CSV export**.

**Admin CMS** (`/admin`) — dashboard with live stats plus CRUD for every content
type, a **tabbed Site Settings editor**, and **Modular Feature Control**
(enable/disable any module without code).

**Auth** — login, register (with referral codes), forgot/reset password, email
verification, role-based access (11 roles), customer + rider portals.

**REST API** (`/api/v1`) — Sanctum token auth covering content, orders, payments,
wallet, loyalty, reviews, subscriptions, and rider endpoints for the Flutter apps.

**Nigerian-market** — ₦ currency, Paystack/Flutterwave, floating WhatsApp +
Call-Now buttons, Google Maps, offline payment verification, delivery zones/LGAs.

---

## Modular feature control

Every major feature is a row in the `modules` table. The Super Admin toggles any
module on/off at **Admin → Modules** with no code changes. Templates and menus
call `module_enabled('key')`; controllers `abort_unless(module_enabled('shop'))`.
Core modules can't be disabled. This lets the platform scale from a single
neighborhood laundry to a multi-branch enterprise using only the features needed.

---

## REST API (v1)

Base URL: `/api/v1`. Auth via `Authorization: Bearer <token>`.

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET  | `/home` | — | Aggregated home payload (sliders, featured services, testimonials, counters, pricing, latest posts) |
| GET  | `/settings` | — | Branding, contact & currency settings |
| GET  | `/services` · `/services/{slug}` | — | Service list / detail |
| GET  | `/posts` · `/posts/{slug}` | — | Blog list / detail |
| GET  | `/pricing` · `/team` · `/faqs` | — | Pricing plans / team / FAQs |
| GET  | `/pages/{slug}` | — | CMS page content |
| POST | `/auth/register` · `/auth/login` | — | Register / login, returns token |
| GET  | `/auth/user` · POST `/auth/logout` | ✓ | Profile / revoke token |
| GET/POST | `/orders` · GET `/orders/{no}` | ✓ | List / create / track orders |
| POST | `/orders/{no}/pay` · GET `/payments/{ref}/verify` | ✓ | Pay & verify |
| GET  | `/wallet` · POST `/wallet/fund` | ✓ | Wallet balance / funding |
| POST | `/loyalty/redeem` · `/orders/{no}/review` | ✓ | Redeem points / review |
| GET/POST | `/subscriptions` | ✓ | List / create subscription |
| GET  | `/rider/orders` · POST `/rider/orders/{no}/status` | ✓ | Rider endpoints |
| POST | `/webhooks/paystack` · `/webhooks/flutterwave` | sig | Gateway webhooks (async payment confirmation) |

**Webhooks:** point your Paystack dashboard at `/{APP_URL}/api/v1/webhooks/paystack`
(verified via HMAC-SHA512 of the body with your secret key) and Flutterwave at
`/{APP_URL}/api/v1/webhooks/flutterwave` (verified via the *Secret hash* you set
in the dashboard and save under Admin → Settings as `flutterwave_webhook_hash`).
Both are idempotent — safe to retry.

```bash
# Example: login then fetch profile
TOKEN=$(curl -s -X POST /api/v1/auth/login -d '{"email":"customer@xlaundry.com","password":"password"}' \
  -H 'Content-Type: application/json' | jq -r .token)
curl /api/v1/auth/user -H "Authorization: Bearer $TOKEN"
```

---

## Architecture notes

- **`app/helpers.php`** — global helpers: `setting()`, `module_enabled()`,
  `money()`, `media()`, `theme_asset()`.
- **`media($path, $fallback)`** — resolves uploaded files (public disk) OR bundled
  template assets (`assets/…`) OR a fallback, so seeded template content and
  admin uploads render through one code path.
- **`ResourceController`** — a config-driven admin CRUD engine; each resource
  controller only declares its model, labels, table columns and form fields.
- **View composer** shares navigation menus with every public view.
- Original template assets live untouched in `Html_Templates/` (reference) and
  are served from `public/assets/`.

---

## Security

- **Rate limiting** — web login locks out after 5 failed attempts (per email+IP);
  API auth is throttled to 10 req/min and authenticated API routes to 60 req/min
  per user.
- **RBAC** — 11 roles; admin/staff areas gated by middleware, resource ownership
  checks throughout the customer/rider portals.
- **Webhooks** — signature-verified (HMAC / secret-hash) and idempotent.
- **Uploads** — validated (image/size) and stored on the public disk via
  `storage:link`.

## Testing

```bash
php artisan test
```

68 feature tests cover the public site, RBAC, module gating, the order workflow,
payments/wallet/webhooks, rate limiting, loyalty/referrals/subscriptions/reviews,
and shop/inventory/
reporting.

## Deploying

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for the full go-live guide, and use the
`.env.production.example` template. The gate is:

```bash
php artisan xlaundry:production-check   # must exit 0
```

It blocks on: `APP_DEBUG=true`, a localhost `APP_URL`, no payment gateway keys
(mock mode auto-approves payments — the app refuses this in production),
unroutable mail, missing storage link, or an admin still using the demo password.

> Seed production with `php artisan db:seed --class=ProductionSeeder --force`
> (scaffolding + one generated-password admin). `DatabaseSeeder` is the **demo**
> seeder — it creates accounts with the password `password`; never run it live.

## Roadmap

The web platform and REST API are complete across all planned modules. Remaining
work is external to this repository:

- **Flutter apps** — Customer & Rider mobile apps consuming the `/api/v1` REST API
  (the backend endpoints are ready).
- **Live payment keys** — add real Paystack/Flutterwave keys in Admin → Settings
  to switch the gateways out of dev-mock mode; wire provider webhooks for
  asynchronous confirmation.
- **Staff app & advanced HR/payroll** — the roles and structure are in place.

---

## License

Proprietary — © X-Laundry. Built on the Laravel framework (MIT).
