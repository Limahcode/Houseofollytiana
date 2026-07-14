# Implementation Plan - HouseOfOllytiana Fashion Store

This plan details the development of **HouseOfOllytiana Clothing**, a luxury Ankara fashion e-commerce store built on Laravel 12, Blade, and Tailwind CSS v4.

---

## User Review Required

> [!IMPORTANT]
> The checkout model has **no online payment gateway** (per the specification). The customer places an order, which is stored in the database, and is then immediately redirected to WhatsApp with a prefilled, beautifully formatted message detailing the order.
>
> **Do NOT implement yet**: Paystack/Flutterwave, admin auth, user accounts, coupons, wishlists, reviews, or delivery-fee-by-location.

We will configure the WhatsApp business line and delivery flat rate via `.env` (defaulting to ₦3,000 for shipping and a test phone number).

---

## Open Questions

None currently. The requirements are fully detailed in [context.md](file:///c:/projects/houseofollytiana/context.md).

---

## Proposed Changes

We will build the application in logical layers: Database & Models first, followed by Controllers & Logic, Views & Frontend design, and finally Routing, Configuration, and Testing.

### 1. Database & Seeding

We will write a seeder for the catalog containing premium products with multiple sizes (`S`, `M`, `L`, `XL`, `XXL`, `Custom`), pricing/sale pricing, and descriptions.

#### [NEW] [ProductSeeder.php](file:///c:/projects/houseofollytiana/database/seeders/ProductSeeder.php)
Create a seeder with 6 initial items:
1. *Oma Ankara Maxi Gown* (Ankara gowns) - ₦24,500 (Sale: ₦19,900)
2. *Adire Two-Piece Set* (Two-piece outfits) - ₦28,000
3. *Kiki Palazzo Set* (Palazzo sets) - ₦22,000 (Sale: ₦18,500)
4. *Tiwa Butterfly Dress* (Dresses) - ₦15,000
5. *Zola Ankara Wrap Dress* (Dresses) - ₦26,000
6. *Bisi Wide-Leg Jumpsuit* (Women's wear) - ₦30,000

#### [MODIFY] [DatabaseSeeder.php](file:///c:/projects/houseofollytiana/database/seeders/DatabaseSeeder.php)
Call the `ProductSeeder`.

---

### 2. Configuration & Routing

#### [NEW] [ollytiana.php](file:///c:/projects/houseofollytiana/config/ollytiana.php)
Create a configuration file to store the shop parameters:
```php
<?php
return [
    'whatsapp_phone' => env('WHATSAPP_PHONE_NUMBER', '2348030000000'), // Replace with business phone
    'shipping_fee' => env('SHIPPING_FEE', 3000.00), // Standard flat shipping fee in NGN
    'currency_symbol' => '₦',
];
```

#### [MODIFY] [web.php](file:///c:/projects/houseofollytiana/routes/web.php)
Register the routes:
- `/` - Catalog Index (replacing the welcome page)
- `/products/{slug}` - Product Detail page
- `/cart` - View Cart page
- `/cart/add` - Add item to cart (POST)
- `/cart/update` - Update item quantity (POST)
- `/cart/remove` - Remove item from cart (POST)
- `/checkout` - Checkout form
- `/checkout/store` - Process checkout (POST)
- `/orders/{order_number}/redirect` - Intermediate page displaying order status and automatically redirecting to WhatsApp.

---

### 3. Controllers & Logic

We need session-based cart management and order creation.

#### [NEW] [ProductController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/ProductController.php)
Handles loading products list (filtered by category, price, sorted) and the details of a single product.

#### [NEW] [CartController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/CartController.php)
Handles session-based cart operations:
- Cart items will be keyed by `product_id . '-' . size` since different sizes of the same product count as separate cart rows.

#### [NEW] [CheckoutController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/CheckoutController.php)
Handles:
- Loading the checkout form.
- Form validation.
- Generating a unique order number (e.g. `OLLY-YYYYMMDD-[4 random digits]`).
- Saving the `Order` and its `OrderItem`s in a database transaction.
- Clearing the cart session.
- Generating the prefilled WhatsApp order summary.

---

### 4. Views & Premium UI Design

We will implement a luxury aesthetic:
- **Palette**: Sleek cream (`#FDFDFC`), dark charcoal (`#1B1B18`), gold/mustard accents (`#D4AF37` / `#C5A880`), and light beige backgrounds.
- **Typography**: Playfair Display for headers, Outfit or Instrument Sans for body.
- **Micro-animations**: Smooth hover transitions, fade-ins, and button state animations.
- **Responsiveness**: Mobile-first grid layouts.

We will create:
- [NEW] [app.blade.php](file:///c:/projects/houseofollytiana/resources/views/layouts/app.blade.php) - Main layout with navigation header (logo + cart counter) and footer.
- [NEW] [index.blade.php](file:///c:/projects/houseofollytiana/resources/views/products/index.blade.php) - Catalog index.
- [NEW] [show.blade.php](file:///c:/projects/houseofollytiana/resources/views/products/show.blade.php) - Product details with interactive image selector and size selector.
- [NEW] [index.blade.php](file:///c:/projects/houseofollytiana/resources/views/cart/index.blade.php) - Cart listing.
- [NEW] [index.blade.php](file:///c:/projects/houseofollytiana/resources/views/checkout/index.blade.php) - Checkout forms.
- [NEW] [redirect.blade.php](file:///c:/projects/houseofollytiana/resources/views/checkout/redirect.blade.php) - Order success with a button and auto-redirect to WhatsApp.

---

### 5. Product Image Generation

To maintain the premium look without using generic placeholder images:
- We will use `generate_image` to create 5 stunning luxury Ankara fashion images and save them under `public/images/products/`.

---

## Verification Plan

### Automated Tests
We will write feature tests to ensure the core flows work perfectly:
- [NEW] [CartTest.php](file:///c:/projects/houseofollytiana/tests/Feature/CartTest.php): Tests adding items with different sizes, adjusting quantities, and totals calculation.
- [NEW] [CheckoutTest.php](file:///c:/projects/houseofollytiana/tests/Feature/CheckoutTest.php): Tests form validation, database persistence, and correctness of WhatsApp URL redirection text formatting.

We will run:
```bash
php artisan test
```

### Manual Verification
- Deploy/start server and test the user flow:
  1. Browse catalog & filter.
  2. Select product, choose size and quantity, add to cart.
  3. Edit cart quantity.
  4. Fill checkout form and submit.
  5. Validate WhatsApp redirect URL structure and message.
