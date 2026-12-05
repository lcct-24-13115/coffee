# ☕ kapeh.anne — Coffee Ordering System

A simple ordering website for a coffee shop, built with PHP and MySQL (runs on XAMPP).
Customers browse the menu, customize drinks, and place an order. Staff manage orders from an admin page.

## Features
- Menu by category with flavors/options and add-ons
- Cart and checkout (multi-language UI)
- Prices are computed on the **server**, so totals can't be tampered with
- **Admin page**: order queue with status (pending → preparing → ready → done), daily sales summary, and a "sold out" toggle per product

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\coffee`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` → **Import** → run `schema.sql`, then `seed.sql` (once).
   - *Already have the old database?* Run `migration_v2.sql`, then `migration_v3.sql` instead. Your orders are kept.
4. Copy `db.example.php` to `db.php` and set your DB settings (the XAMPP default works as-is: user `root`, empty password).
5. Open `http://localhost/coffee/setup_admin.php`, create your admin account, then **delete `setup_admin.php`**.
6. Shop: `http://localhost/coffee/` · Admin: `http://localhost/coffee/admin.php`

## Before putting it online
- Use a dedicated MySQL user with a strong password in `db.php`, never `root`.
- Delete `setup_admin.php`.
- Serve it over HTTPS.
- GitHub Pages cannot run PHP; use a PHP host.

## Files
| File | Purpose |
|---|---|
| `index.php` | Customer menu, cart, checkout |
| `order.php` | Validates and saves an order (JSON API) |
| `admin.php` | Admin login, live orders, menu availability |
| `track.php` | Customer order tracking page |
| `setup_admin.php` | One-time admin account creation |
| `db.php` / `db.example.php` | Database connection (`db.php` is git-ignored) |
| `schema.sql` / `seed.sql` / `migration_v2.sql` / `migration_v3.sql` | Database structure, starter menu, upgrade scripts |
