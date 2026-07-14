# Implementation Plan - Admin Panel Implementation

This plan details the addition of a secure, lightweight **Admin Panel** to the HouseOfOllytiana e-commerce store. 

---

## User Review Required

> [!IMPORTANT]
> To avoid installing heavy authentication packages (like Breeze or Jetstream) which would overwrite our customized Tailwind CSS v4 configurations, we will implement a custom, lightweight session authentication system using standard Laravel `Auth` capabilities.
>
> We will seed a default admin user:
> - **Email**: `admin@houseofollytiana.com`
> - **Password**: `admin123` (or configurable in `.env` as `ADMIN_PASSWORD`)

---

## Open Questions

None currently. The user requested standard admin features: product uploads, product editing/deletion, order overview, and updating order status.

---

## Proposed Changes

We will create the admin area, authenticate it, implement the forms, and update tests.

### 1. Database & Seeding

We need to seed the default admin account.

#### [MODIFY] [DatabaseSeeder.php](file:///c:/projects/houseofollytiana/database/seeders/DatabaseSeeder.php)
Seed an admin user:
```php
\App\Models\User::firstOrCreate(
    ['email' => 'admin@houseofollytiana.com'],
    [
        'name' => 'Ollytiana Admin',
        'password' => bcrypt(env('ADMIN_PASSWORD', 'admin123')),
    ]
);
```

---

### 2. Routes & Middleware

#### [NEW] [AdminMiddleware.php](file:///c:/projects/houseofollytiana/app/Http/Middleware/AdminMiddleware.php)
Create a simple middleware that checks if the authenticated user is an admin (or simply logged in, as this is a single-admin application). If not, redirects to the admin login page.

#### [MODIFY] [web.php](file:///c:/projects/houseofollytiana/routes/web.php)
Define the admin routes:
- `/admin/login` (GET/POST) - Login form and authentication
- `/admin/logout` (POST) - Logout
- Wrap these in the middleware:
  - `/admin/dashboard` (GET) - Overview statistics
  - `/admin/products` (GET) - List products
  - `/admin/products/create` (GET) - Add product form
  - `/admin/products` (POST) - Store uploaded product
  - `/admin/products/{id}/edit` (GET) - Edit product form
  - `/admin/products/{id}` (PUT) - Update product
  - `/admin/products/{id}` (DELETE) - Delete product
  - `/admin/orders` (GET) - List all logged orders
  - `/admin/orders/{id}` (GET) - View single order details
  - `/admin/orders/{id}/status` (PATCH) - Update order status (Pending, Completed, Cancelled)

---

### 3. Controllers & Logic

#### [NEW] [AdminAuthController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/Admin/AdminAuthController.php)
Handles the login form, validating admin credentials, logging in, and logging out.

#### [NEW] [AdminProductController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/Admin/AdminProductController.php)
Handles:
- Loading products listing.
- Handling file uploads for product images (saving them to `public/images/products/`).
- Validating product fields (checking pricing, slug uniqueness, and sizes).
- Performing product create, edit, and delete operations.

#### [NEW] [AdminOrderController.php](file:///c:/projects/houseofollytiana/app/Http/Controllers/Admin/AdminOrderController.php)
Handles:
- Listing orders with status filtering.
- Viewing specific order details (including order items, buyer details, and note details).
- Changing order status.

---

### 4. Admin Views & Premium UI Design

We will build the admin UI matching our elegant fashion branding:
- Clean minimalist sidebar, stats overview cards, responsive tables for listings.
- Rich form layout for adding products, with checklists for sizes and file input for images.
- Status update toggles for orders.

We will create:
- [NEW] [admin.blade.php](file:///c:/projects/houseofollytiana/resources/views/layouts/admin.blade.php) - Admin master layout template.
- [NEW] [login.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/login.blade.php) - Admin login form.
- [NEW] [dashboard.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/dashboard.blade.php) - Statistics overview.
- [NEW] [index.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/products/index.blade.php) - Products list table.
- [NEW] [create.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/products/create.blade.php) - Add product form.
- [NEW] [edit.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/products/edit.blade.php) - Edit product form.
- [NEW] [index.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/orders/index.blade.php) - Orders list table.
- [NEW] [show.blade.php](file:///c:/projects/houseofollytiana/resources/views/admin/orders/show.blade.php) - Order details view and status updater.

---

## Verification Plan

### Automated Tests
We will write a new feature test class:
- [NEW] [AdminTest.php](file:///c:/projects/houseofollytiana/tests/Feature/AdminTest.php):
  - Tests admin login and session creation.
  - Tests middleware block for unauthenticated users.
  - Tests product creation (including mock file upload), edit, and delete.
  - Tests order listing and status change.

We will run:
```bash
php artisan test
```

### Manual Verification
- Log in to `/admin/login` using credentials.
- Navigate to the product creation form. Upload a mock image, fill sizes, prices, and name, and verify the product displays immediately on the home catalog `/`.
- Place an order on the client site, go back to `/admin/orders`, verify the order is displayed in the list, click to view it, change status to "Completed", and verify the status is saved.
