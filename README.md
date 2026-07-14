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

## What's included (Phase 1)

**Dynamic public website** — faithful to the template, fully DB-driven:
Home (15 editable sections), About, Services + details, Pricing, Team + details,
Gallery, FAQ, Blog + details + comments, Contact, Booking, Search, generic CMS
pages (Privacy, Terms, Careers), 404.

**Admin CMS** (`/admin`) — dashboard with live stats plus CRUD for: Hero Slides,
Services, Service Categories, Pricing Plans, Features/Why-Us, Process Steps,
Counters, Team, Testimonials, FAQs, Gallery, Partners, Blog Posts & Categories,
Pages, Menus, Users/Staff, Contact Messages, Subscribers — plus a **tabbed Site
Settings editor** and **Modular Feature Control** (enable/disable any module).

**Auth** — login, register, forgot/reset password, email verification, role-based
access (11 roles), customer portal.

**REST API** (`/api/v1`) — Sanctum token auth + public content endpoints for the
Flutter apps (see below).

**Nigerian-market** — ₦ currency, Paystack/Flutterwave env config, floating
WhatsApp + Call-Now buttons, Google Maps embed.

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
| POST | `/auth/register` | — | Register, returns token |
| POST | `/auth/login` | — | Login, returns token |
| GET  | `/auth/user` | ✓ | Current user profile |
| POST | `/auth/logout` | ✓ | Revoke current token |
| POST | `/bookings` | ✓ | Create a pickup booking |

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

## Roadmap (subsequent phases)

The data model and module registry already reserve these; they build out on the
same foundation:

- **Operational core** — full Orders with the 16-status workflow, pickup/delivery
  scheduling, rider assignment & tracking.
- **Commerce** — Shop products/cart/checkout, Wallet, Loyalty & Referrals,
  Subscriptions, Paystack/Flutterwave payment processing & webhooks.
- **Operations** — Multi-branch, Inventory, CRM, Staff/HR, Reporting & exports.
- **Flutter apps** — Customer & Rider apps consuming the REST API.

---

## License

Proprietary — © X-Laundry. Built on the Laravel framework (MIT).
