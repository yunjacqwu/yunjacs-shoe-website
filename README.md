# yunjac's Shoe Website

PHP + MySQL online shoe store with a customer storefront (`web/`) and an admin panel (`adminpanel/`).

## Requirements

- XAMPP (Apache + MySQL) with PHP 8.0+ and the `mysqli` extension
- Node.js with npm (only needed to install the admin panel's front-end libraries)

## Setup

1. Put the project in `htdocs`, e.g. `C:\xampp\htdocs\yunjacs-shoe-website`.
2. Install the admin panel's front-end libraries:
   ```bash
   cd adminpanel
   npm install
   ```
   This creates `adminpanel/node_modules/`. It is not committed to git.
3. Create the database and import the schema:
   ```sql
   CREATE DATABASE toko_online CHARACTER SET utf8mb4;
   ```
   Then import `toko_online.sql` into `toko_online`.
4. If your database was created from an older dump, add the `weight` column:
   ```sql
   ALTER TABLE products ADD COLUMN weight varchar(191) NOT NULL DEFAULT '' AFTER tax;
   ```
   For the checkout (billing details, notes, payment method, order code, status) also run the migration once:
   ```bash
   mysql -u root -p toko_online < migrations/001_checkout_fields.sql
   ```
   For the saved billing address on the Settings page, also run `migrations/002_user_address.sql` the same way, `migrations/003_order_size.sql` for the shoe size shown on Order Details, and `migrations/004_user_profile.sql` for the profile photo and billing details on the Settings page. Profile photos are saved in `uploads/avatars/`. Run `migrations/005_order_billing.sql` last: it stores the billing address and company of each order (the checkout needs it).
   New installs already get these columns from `toko_online.sql`.
5. Check the database connection in `config.php` (host, user, password, database name).
6. Make an admin account. Register through the site, then:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
   ```

## Running

1. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. Open `http://localhost/yunjacs-shoe-website/login.php` in your browser.
3. Log in:
   - Admin accounts go to the admin panel (`adminpanel/index.php`).
   - Other accounts go to the storefront (`web/indexu.php`).
4. New customers can register at `register.php`.

## Layout

- `splash.php`: opening splash, shown once per session before login and register
- `login.php`, `register.php`, `logout.php`: account pages
- `web/`: storefront (shop, product detail, cart, checkout, order history)
- `adminpanel/`: admin dashboard, products, categories, users, orders
- `adminpanel/includes/auth.php`: admin-only guard used by every admin page
- `adminpanel/package.json`: admin front-end libraries (installed into `node_modules/`)
- `toko_online.sql`: database schema and sample data

## Notes

- All database access uses prepared statements through `db_exec()` in `config.php`.
- Prices, product names and images are read from the database when adding to the cart; the browser's values are not trusted.
- Checkout validates the billing details on the server, checks stock and runs in a transaction. One checkout creates one `orders` row per cart item, grouped by `order_code`.
- If you delete `adminpanel/node_modules/`, run `npm install` in `adminpanel/` again before opening the admin panel.
