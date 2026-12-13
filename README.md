# Medical Appointment System

A PHP and MySQL appointment booking app. Use a PHP-enabled web server such as XAMPP Apache; GitHub Pages cannot run its PHP backend.

## Project layout

- `public/` contains browser pages, API endpoints, and public assets.
- `src/` contains shared PHP database and API helpers. Apache access is blocked by the root `.htaccess` file.
- `database/schema.sql` creates empty application tables without exporting user or sample records.
- `medical_appointment.sql` is intentionally excluded from Git because it contains sample account data and password hashes.

## Run with XAMPP

1. Put the project folder in `xampp/htdocs` and start Apache and MySQL.
2. Create a database named `medical_appointment`, select it, then import `database/schema.sql` in phpMyAdmin.
3. Open `http://localhost/medical_appointment/`.
4. Create a patient account through Registration. For an admin account, generate a password hash with `php -r "echo password_hash('choose-a-password', PASSWORD_DEFAULT), PHP_EOL;"` and insert the username and hash into the `admins` table.

By default, the local database connection uses XAMPP's `localhost`, `root`, blank password setup. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables for a hosted database.

## Deploy on Render

The repository includes a Docker web service definition in `render.yaml` and a PHP Apache `Dockerfile`.

1. Create a private MySQL service in Render using Render's `render-examples/mysql` template. Set `MYSQL_DATABASE=medical_appointment`, create a dedicated `MYSQL_USER` and secure `MYSQL_PASSWORD`, and add the required disk mounted at `/var/lib/mysql`. Keep the database service private.
2. Import `database/schema.sql` into that database using a database client such as [Adminer on Render](https://render.com/docs/deploy-adminer). Do not import the ignored `medical_appointment.sql` dump.
3. Create the web service from this GitHub repository using its Blueprint (`render.yaml`). Provide the database service's internal hostname as `DB_HOST`, plus the database name, username, and password. Keep `DB_PORT` set to `3306`.
4. The app service can run on the free plan, but uploaded profile pictures are ephemeral without persistent storage. To keep them, use a paid web-service plan and attach a disk mounted at `/var/www/html/public/assets/images/uploads`.

Render's free web services can spin down when idle. Its MySQL-on-Render setup uses a persistent disk; review the current Render plan and disk costs before creating those services.
