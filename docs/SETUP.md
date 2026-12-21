# Setup Guide

Detailed setup for the CodeIgniter Business Admin Starter: local development with SQLite, production with MySQL, a go-live checklist, updating, and troubleshooting.

## Requirements

- PHP 8.1 or newer (developed on PHP 8.3) with extensions: `intl`, `mbstring`, `curl`, `xml`, `zip`, `json`, and `sqlite3` for local development or `mysql` (mysqli) for production
- Composer
- A web server (Apache/Nginx) for production, or PHP's built-in server via `php spark serve` for local development
- MySQL 5.7+ / MariaDB 10.3+ for production (optional for local development)

## Local development (SQLite, zero setup)

```bash
# 1. Get the code and install dependencies
git clone https://github.com/jagmeetlal/codeigniter-business-admin-starter.git
cd codeigniter-business-admin-starter
composer install

# 2. Create your environment file (defaults to SQLite)
cp .env.example .env

# 3. Create the database tables (SQLite file is created in writable/)
php spark migrate

# 4. Seed demo accounts, default settings and demo leads
php spark db:seed DatabaseSeeder

# 5. Run the local server
php spark serve
```

Open http://localhost:8080 and sign in with a demo account:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| Staff | `staff@example.com` | `staff123` |
| Customer | `customer@example.com` | `customer123` |

These are demo-only credentials for local testing. In `development` environment, the forgot-password flow shows the reset link on screen so you can test it without a mail server.

## Production setup (MySQL)

### 1. Create the database and user

```sql
CREATE DATABASE business_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'business_admin'@'localhost' IDENTIFIED BY 'use-a-strong-password';
GRANT ALL PRIVILEGES ON business_admin.* TO 'business_admin'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Configure `.env` on the server

Copy `.env.example` to `.env` on the server (never commit the real `.env`), then set:

```ini
CI_ENVIRONMENT = production
app.baseURL = 'https://your-domain.example/'

# Comment out the SQLite3 block, then set the MySQL block:
database.default.hostname = localhost
database.default.database = business_admin
database.default.username = business_admin
database.default.password = your-real-password
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci
```

Generate an encryption key:

```bash
php spark key:generate
```

### 3. Install, migrate, and (carefully) seed

```bash
composer install --no-dev --optimize-autoloader
php spark migrate
```

Do **not** run `php spark db:seed DatabaseSeeder` in production unless you need a first admin login. If you do seed, immediately sign in, create your real admin account, then change or delete all three demo accounts and delete the demo leads (names start with "Demo Lead").

### 4. Configure email (password reset)

Password reset links are emailed only when email is configured. Set real SMTP values in `.env`:

```ini
email.fromEmail = no-reply@your-domain.example
email.fromName = 'Your Business Name'
email.protocol = smtp
email.SMTPHost = smtp.your-provider.example
email.SMTPUser = your_smtp_user
email.SMTPPass = your_smtp_password
email.SMTPPort = 587
email.SMTPCrypto = tls
```

Test the forgot-password flow with a real account after configuring this.

### 5. Web server

- Point the document root at the `public/` folder — never at the project root.
- Make `writable/` (and its subfolders) writable by the web server user.
- Serve over HTTPS. Once HTTPS works, consider `app.forceGlobalSecureRequests = true` in `.env`.

## Production checklist

- [ ] `CI_ENVIRONMENT = production` in `.env`
- [ ] `app.baseURL` set to your real HTTPS URL
- [ ] Demo accounts deleted or passwords changed; demo leads deleted
- [ ] Real admin account created and tested
- [ ] SMTP configured and password reset tested end to end
- [ ] Document root is `public/`; `.env`, `app/`, `writable/` not web-accessible
- [ ] `writable/` writable by the web server user
- [ ] `php spark key:generate` run
- [ ] Business settings updated (name, email, phone, timezone, currency) under Admin → Settings
- [ ] Database backups scheduled

## Updating

```bash
git pull
composer install
php spark migrate
```

Back up your database before updating. Check [CHANGELOG.md](../CHANGELOG.md) for what changed in each version.

## Troubleshooting

**"Unable to connect to the database" / database errors**
Check the `database.default.*` values in `.env`. For SQLite, make sure `writable/` is writable so the database file can be created. For MySQL, confirm the database exists, the user has privileges, and the `mysql` PHP extension is installed (`php -m | grep mysql`).

**404 on every page except the home page**
Your web server is not rewriting URLs to `public/index.php`. For Apache, enable `mod_rewrite` and allow `.htaccess` overrides. For Nginx, add a `try_files $uri $uri/ /index.php$is_args$args;` rule. Locally, use `php spark serve` instead of a plain PHP server.

**"The action you requested is not allowed" (CSRF)**
Usually a stale form or expired session: reload the page and submit again. If it happens on every submit, check that cookies are being saved (correct `app.baseURL`, no mixed HTTP/HTTPS).

**Password reset email never arrives**
Email is sent only when `email.fromEmail` is set in `.env` with working SMTP settings. Check `writable/logs/` for mail errors, and verify your SMTP host/port/encryption with your provider. The on-screen reset link appears only in `development` environment, never in production.

**Blank page / 500 error in production**
Check `writable/logs/` for the error. Common causes: `writable/` not writable, missing PHP extension (`intl` is required by CodeIgniter 4), or `composer install` not run on the server.

**Demo login does not work**
Run `php spark db:seed DatabaseSeeder` (local only). The seeder is idempotent — running it again does not duplicate accounts, settings, or demo leads.
