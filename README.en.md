# نوش‌جان (Nooshjan) — Homemade Food Delivery Platform

[فارسی](README.md) | **English**

A Laravel 13 application, entirely in **Persian (Farsi)** and **RTL**, that lets home cooks sell
portions of the food they cook today, customers order them for pickup or courier delivery, and an
admin team run the marketplace.

> Example: *Maryam* logs in and posts "3 portions of Ghormeh Sabzi for today, ready 13:00–16:00"
> with photos, a description and a price. Neighbours see it in "today's food", order it, pay by
> cash / wallet / online gateway and track it until delivery.

---

## 1. Features

### Customers (visitors)
- Browse today's food (and tomorrow's) with live remaining portions and ready windows
- Search + filters: category, city, cook, ready time (lunch/dinner), delivery mode, dietary tags, price range, sorting
- Rich dish pages: gallery, ingredients, allergens warning, dietary tags, spice level, calories, cook card, reviews
- Guest cart that merges into the account after login
- Checkout with per-cook delivery mode (**pickup / courier**) and payment method (**cash / wallet / online**), address book with map coordinates (browser geolocation), order notes, coupon codes
- Online payment through a built-in **sandbox gateway** (a real Zarinpal integration point is provided)
- Order tracking with a visual timeline and auto-refresh, cancel before preparation, confirm delivery, reorder in one click
- Reviews with star ratings (food / packaging / delivery), cook replies
- Wallet (top-up via gateway, refunds, admin adjustments) and **loyalty points** convertible to credit
- Follow cooks & favourite dishes, notifications (in-app + SMS), support tickets, content reports
- Recipes, articles and announcements

### Cooks
- Apply to become a cook (kitchen info, national ID, IBAN) → admin approval
- Dish catalogue with photos, ingredients, allergens, dietary tags (moderated by admin)
- **Menu planning**: portions per day, ready window, price overrides, today's photo & note, weekly recurring menus
- Order inbox with auto refresh: accept / reject / start preparing / ready / handed over / cancel with reason
- Choose allowed **delivery modes** and **payment methods** (limited to what the admin enables)
- Delivery fee, free-delivery threshold, delivery radius, minimum order, preparation time, auto-accept
- Earnings dashboard, reviews & replies, **settlements** (payout requests, commission per order)
- Temporary close / open switch

### Couriers
- Apply → admin approval; on/off duty toggle with location update
- Available missions nearby (same city), accept, pick up ("on my way"), deliver; cash collection hints
- Route links to Google Maps, delivery history, earnings per delivery

### Admins
- Dashboard: KPIs, 14-day sales chart, orders by status, top dishes/cooks, pending approvals
- Users (suspend, wallet adjustments, roles), cooks (approve/reject/suspend, custom commission), couriers
- Dishes moderation, categories, cities
- Orders: list/filter, force status changes, assign courier, register cash collection
- **Platform settings**: commission %, **enabled payment methods**, **enabled delivery modes**, delivery fees, auto-cancel, auto-complete, menu horizon, loyalty rules, review moderation, support contacts, static pages
- Coupons, content (posts/recipes with a rich editor), banners, reviews, user reports, payout requests, tickets, audit log

### Platform / technical
- Persian Jalali dates (dependency-free converter), Persian digits, Vazirmatn font, RTL layout
- Demo assets: `scripts/generate-seed-images.sh` (optional, needs the `z-ai` CLI) + `scripts/convert-seed-images.php` regenerate the seed photography
- Mobile-first responsive UI with a bottom navigation, PWA manifest
- Order state machine with guarded transitions, refunds on cancellation, portion locking against overselling
- Scheduled jobs: auto-cancel stale orders, auto-complete delivered orders, publish recurring menus, close expired menus
- OTP login / registration via SMS (log driver by default, Kavenegar ready), notifications
- Feature test suite covering the critical flows

---

## 2. Requirements

- PHP ≥ 8.3 with `gd`, `mbstring`, `openssl`, `pdo_sqlite` (or `pdo_mysql`), `zip`, `curl`
- Composer 2, Node.js 20+ and npm
- SQLite (default) or MySQL 8+

## 3. Installation

```bash
composer install
cp .env.example .env
php artisan key:generate

# database (SQLite needs an empty file)
touch database/database.sqlite
php artisan migrate --seed        # or: php artisan migrate:fresh --seed

npm install
npm run build                     # or: npm run dev for hot reload

php artisan storage:link
php artisan serve                 # http://localhost:8000
```

Open <http://localhost:8000>. The seeder creates a full demo: 6 approved cooks, 32 dishes with photos,
today's and tomorrow's menus, orders in every state, reviews, coupons, recipes and banners.

The demo menus are **time-aware**: a menu whose ready window has already passed when you seed
(e.g. lunch items if you install the app in the evening) is listed for the following day instead,
so the storefront always has something orderable.

### Demo accounts (password: `password`)

| Role | Name | Mobile |
|---|---|---|
| Admin | مدیر نوش‌جان | `09120000001` |
| Cook | مریم (آشپزخانهٔ مریم – 3 portions of Ghormeh Sabzi, 13:00–16:00, today or tomorrow) | `09120000002` |
| Cook | نرگس | `09120000003` |
| Cook | زهرا | `09120000004` |
| Courier | رضا (on duty) | `09120000008` |
| Customer | سارا (wallet 450,000 Toman, orders in progress) | `09120000010` |
| Customer | علی | `09120000011` |
| Pending cook applicant | کاوه | `09120000012` |

One-time codes (OTP login / registration) are displayed on screen in development
(`OTP_DEV_SHOW=true`); in production they are sent by SMS.

## 4. Configuration

| Setting | Where | Notes |
|---|---|---|
| Payment gateway | `.env` → `PAYMENT_DRIVER` | `sandbox` (built-in simulator) or `zarinpal` + `ZARINPAL_MERCHANT` |
| SMS | `.env` → `SMS_DRIVER` | `log` writes to `storage/logs/sms.log`; `kavenegar` + `KAVENEGAR_API_KEY`, `SMS_SENDER` |
| Show OTP in UI | `OTP_DEV_SHOW` | keep `false` in production |
| Queue | `QUEUE_CONNECTION` | `sync` works out of the box; use `database`/`redis` + `queue:work` in production |
| Platform rules | `/admin/settings` | commission, enabled payment methods & delivery modes, fees, auto-cancel, loyalty, … |

Scheduler (required for automatic cancellations / recurring menus):

```cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Connecting the real payment gateway

`App\Services\Gateways\ZarinpalGateway` implements `PaymentGateway` and contains the request/verify
calls. Set `PAYMENT_DRIVER=zarinpal` and the merchant key; the sandbox page is bypassed automatically.

## 5. Tests

```bash
php artisan test
```

## 6. Project map

```
app/
  Enums/OrderStatus.php          order lifecycle + allowed transitions
  Http/Controllers/
    Auth/                        password + OTP login, registration
    Customer/                    storefront, cart, checkout, payments, orders, wallet, tickets…
    Cook/  Courier/  Admin/      the three panels
  Models/                        27 Eloquent models
  Services/
    OrderService                 checkout (multi-cook cart → grouped orders), courier assignment
    OrderStateMachine            guarded transitions + side effects (refunds, notifications, points)
    PaymentService / WalletService / PayoutService / PointsService
    CouponService / DeliveryFeeCalculator / MenuService / OtpService / SmsService / ImageUploader
    Settings.php                 platform settings (admin-editable, cached)
  Support/Jalali.php             Jalali (Solar Hijri) calendar conversion
database/seeders/DatabaseSeeder.php   Persian demo data
resources/views/                 86 Blade views (RTL)
routes/web.php                   all routes
```

## 7. Security notes

- All money is stored as integers in Toman.
- Portions are decremented inside a transaction with row locks; cancelled orders release them.
- Cooks can only change their own dishes/menus/orders; couriers only their own missions; admin actions are audited.
- Uploaded images are re-encoded (strips scripts), validated by MIME type and size.
