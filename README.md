# Simple E-commerce (PHP, Procedural, MySQL)

## What this package contains
A complete simple e-commerce website built with procedural PHP (MySQLi) and Bootstrap.
- Public site: product listing, product details, cart, checkout, place order.
- Admin panel (password-protected): manage products, view & update orders.
- Uses sessions for cart and admin authentication.
- Images stored in `uploads/`.
- Database SQL file: `db.sql`.

## Requirements
- PHP 7.4+ with mysqli enabled
- MySQL / MariaDB
- Apache (XAMPP, WAMP, or your LAMP stack)
- `uploads/` folder must be writable by the webserver.

## Setup Steps
1. Extract the `simple_ecommerce.zip` into your web server document root (e.g., `htdocs`).
   Example path after extraction: `C:/xampp/htdocs/simple_ecommerce/`

2. Create the database and tables:
   - Using phpMyAdmin or MySQL CLI, import the `db.sql` file included in the project.
   - Example using MySQL CLI:
     ```
     mysql -u root -p < db.sql
     ```

3. Update database credentials:
   - Open `db.php` and set your MySQL host, username, password, and database name if different.

4. Make `uploads/` writable by the webserver (for image uploads).

5. Open the public site:
   - http://localhost/simple_ecommerce/index.php

6. Admin Login:
   - URL: http://localhost/simple_ecommerce/admin/login.php
   - Default credentials:
     - **Username:** admin
     - **Password:** admin123

## Notes
- Password for admin in `db.sql` is stored in plain text for simplicity. For production, replace with a hashed password and use `password_verify()` in the login logic.
- This project is intentionally simple for learning and quick deployment — do not use as-is in production without hardening (CSRF, prepared statements everywhere, input sanitization improvements, file upload restrictions).

Enjoy — you can now edit and expand the app!
