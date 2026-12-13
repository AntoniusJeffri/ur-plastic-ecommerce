# UR-PLASTIC: E-Commerce for Plastic Packaging (Laravel)

A B2B-style web shop for cosmetic and medical plastic packaging (cream pots, urine pots, medicine
spoons, cosmetic bottles and accessories). Buyers browse a catalog with product variants, fill a cart
with minimum-order quantities, check out with a promo code and pay through a **simulated** QRIS or
Virtual Account flow. Admins manage products, categories, promos, users and order status, and can
broadcast notifications. The UI is in Indonesian.

[![Live demo](https://img.shields.io/badge/Live%20demo-demo.metrobox.site-1565C0)](https://demo.metrobox.site/products)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)

**[Live demo](https://demo.metrobox.site/products)**: the catalog, product pages, cart and simulated
checkout run on a self-hosted Ubuntu server (Nginx + PHP-FPM + MySQL). No real payments are processed.

![Product catalog](assets/catalog.png)

![Product detail with minimum order, stock and request-quantity button](assets/product.png)

## My contribution

- **System design.** Designed the data model and workflows for the storefront, checkout, and order management.
- **Development.** Implemented Laravel features for the catalog and checkout, including cart validation, promo codes, and simulated QRIS and virtual account payments.
- **Testing.** Tested purchase and order flows manually and added automated regression coverage for checkout, payment deadlines, and stock release after cancellation or expiration.

## Highlights

- **Full order flow.** Catalog → product variants → cart → shipping → promo → payment → order
  history → review, plus a product-request form for orders above 2,000 units.
- **Stock and promo reservations that cannot leak.** Checkout locks the user, product and variant
  rows inside one transaction. Stock and promo usage are reserved when the order is created and
  released exactly once when the payment is cancelled or expires.
- **Server-side payment deadline.** Each unpaid order gets `payment_expires_at` (10 minutes). Reloading
  the payment page does not restart the timer, and a scheduler job expires overdue orders every minute
  even when the buyer has closed the page.
- **Per-recipient notifications.** Admin broadcasts keep read / starred / archived / deleted state
  per user, so one buyer archiving a broadcast does not hide it for everyone.
- **Regression-tested.** 10 feature tests cover the bugs found during manual end-to-end testing
  (see [Testing](#testing)).

## Architecture

```mermaid
flowchart LR
    B[Buyer browser] --> N[Nginx]
    A[Admin browser] --> N
    N --> L[Laravel 13<br/>Blade views]
    L --> MW{auth / admin<br/>middleware}
    MW --> UC[User controllers<br/>catalog, cart, checkout,<br/>orders, reviews]
    MW --> AC[Admin controllers<br/>products, promos,<br/>orders, broadcast]
    UC --> OP[OrderPayment service<br/>confirm / cancel / expire]
    AC --> OP
    S[Scheduler<br/>every minute] --> OP
    UC --> DB[(MySQL)]
    AC --> DB
    OP --> DB
```

### Order lifecycle

```mermaid
stateDiagram-v2
    [*] --> pending: checkout<br/>(stock + promo reserved)
    pending --> confirmed: simulated payment paid
    pending --> cancelled: buyer cancels / 10-min deadline<br/>(reservation released)
    confirmed --> processing: admin
    processing --> shipped: admin
    shipped --> delivered: admin
    delivered --> [*]: buyer may review
```

Admins cannot reopen a cancelled order or mark an unpaid order as shipped or delivered.

## Features

| Area | What it does |
|---|---|
| Public | Home, catalog with category / best-seller / discount filters, search, product detail, About, FAQ, Contact |
| Account | Register, login, profile |
| Cart | Add, update, remove; minimum order, product stock and variant stock enforced in UI and server |
| Checkout | Shipping details, notes, promo code (re-validated when the order is created) |
| Payment (simulated) | QRIS, BCA VA, BRI VA, CIMB VA, Mandiri VA with a countdown and cancel button |
| Orders | History and status tracking |
| Reviews | Only for orders that are paid **and** delivered, one review per item |
| Notifications | Read, star, archive, delete, per recipient |
| Admin | Dashboard, CRUD for products / categories / promos / users, order status changes, broadcast |

## Data model

| Table | Purpose |
|---|---|
| `users` | Buyers and admins (`role`) |
| `categories`, `products`, `product_variants`, `product_images` | Catalog, stock, minimum order, `sold_count` |
| `carts` | Cart lines per user and variant |
| `orders`, `order_items` | Order header (payment method, `payment_status`, `order_status`, `payment_expires_at`, `reserved_promo_id`) and lines |
| `promos` | Discount codes with usage limits |
| `reviews` | Ratings after delivery |
| `notifications_custom`, `notification_recipient_states` | Broadcasts and each user's state for them |
| `product_requests` | Requests for quantities above the normal limit |

## Testing

`tests/Feature/StorefrontRegressionTest.php` runs on SQLite in memory:

| Test | Guards against |
|---|---|
| `empty_cart_is_rejected_after_shipping` | Creating an order from an empty cart |
| `quantity_respects_minimum_product_stock_and_variant_stock` | Quantities below the minimum or above stock |
| `cancelling_va_releases_stock_and_promo_once` | Stock / promo not returned, or returned twice |
| `removing_promo_restores_total_even_with_old_session_amount` | A removed promo still discounting the total |
| `promo_is_rechecked_when_order_is_created` | An expired promo applied at order time |
| `payment_deadline_persists_on_reload_and_blocks_expired_payment` | Timer restarting on reload, paying after expiry |
| `background_expiration_releases_stock_with_payment_page_closed` | Stock stuck when the buyer leaves |
| `reviews_require_paid_and_delivered_order_and_remain_single` | Reviews on unpaid orders, duplicate reviews |
| `broadcast_state_and_deletion_are_personal` | One user's archive affecting everyone |
| `seeded_placeholder_exists_and_is_used_in_product_detail` | Broken product images |

```bash
php artisan test
```

## Repository layout

```
app/Http/Controllers/User/   storefront: catalog, cart, checkout, orders, reviews, notifications, requests
app/Http/Controllers/Admin/  dashboard, products, categories, promos, users, orders, broadcast
app/Services/OrderPayment.php confirm / cancel / expire with stock and promo release
app/Console/Kernel.php       schedules expireDueOrders every minute
database/migrations/         schema (incl. payment reservations and per-recipient notification state)
database/seeders/            demo catalog, 17 products, sample buyers and an admin
resources/views/             Blade templates (user/, admin/, auth/, layouts/)
public/css/urplastic.css     storefront styles
tests/Feature/               regression tests
assets/                      screenshots for this README
```

## Run it

PHP 8.3, Composer 2 and MySQL / MariaDB.

```bash
git clone https://github.com/AntoniusJeffri/ur-plastic-ecommerce.git
cd ur-plastic-ecommerce
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
```

Create a database, set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`, then:

```bash
php artisan migrate --seed
php artisan serve               # http://127.0.0.1:8000
```

The seeder creates an admin account and ten sample buyers for **local use only**; see
`database/seeders/DatabaseSeeder.php` and change those passwords before exposing a server.

To expire unpaid orders automatically, run the scheduler every minute (cron on Linux):

```cron
* * * * * cd /path/to/ur-plastic-ecommerce && php artisan schedule:run >> /dev/null 2>&1
```

**Nginx note.** `public/products/` (placeholder image) shares its name with the `/products` route.
Use `try_files $uri /index.php?$query_string;` without `$uri/`, or Nginx returns 403 for the catalog.

## Limitations

- Payments are simulated. There is no payment-gateway integration.
- "Login with Google" and "Forgot password" are UI only.
- Product photos in the demo use one placeholder image.

## Context

Semester 4 project (e-commerce platform), Information Systems Study Program, Universitas Multimedia
Nusantara. Originally built with XAMPP and Visual Studio Code on Laravel 9, later hardened (8 bugs
fixed with regression tests), upgraded to Laravel 13 and deployed on a self-hosted Ubuntu server.
