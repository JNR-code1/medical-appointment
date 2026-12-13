# Medical Appointment System

A PHP and MySQL appointment booking app. Use a PHP-enabled web server such as XAMPP Apache; GitHub Pages cannot run its PHP backend.

## Project layout

- `public/` contains browser pages, API endpoints, and public assets.
- `src/` contains shared PHP database and API helpers. Apache access is blocked by the root `.htaccess` file.
- `database/schema.sql` creates empty application tables without exporting user or sample records.
- `medical_appointment.sql` is intentionally excluded from Git because it contains sample account data and password hashes.

## Run with XAMPP

1. Put the project folder in `xampp/htdocs` and start Apache and MySQL.
2. Import `database/schema.sql` in phpMyAdmin. It creates the `medical_appointment` database and tables.
3. Open `http://localhost/medical_appointment/`.
4. Create a patient account through Registration. For an admin account, generate a password hash with `php -r "echo password_hash('choose-a-password', PASSWORD_DEFAULT), PHP_EOL;"` and insert the username and hash into the `admins` table.

By default, the local database connection uses XAMPP's `localhost`, `root`, blank password setup. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables for a hosted database.
