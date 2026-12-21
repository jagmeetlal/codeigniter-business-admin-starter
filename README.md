# CodeIgniter Business Admin Starter

A practical admin-panel starter for small service businesses, built with **PHP, CodeIgniter 4 and MySQL** (SQLite for zero-setup local development).

> **Status: v0.3 in development.** Working now: database schema, demo accounts for each role, registration, login/logout, forgot/reset password, role permissions, admin user management, dashboard with real user stats, and business settings stored in the database. It is not production-ready yet — see the roadmap below.

![Login screen](docs/login.png)

![Dashboard screen](docs/dashboard.png)

![Admin users screen](docs/users.png)

![Business settings screen](docs/settings.png)

## Why this exists

Small businesses — immigration consultants, education agents, clinics, local services — keep rebuilding the same admin basics: login, staff roles, a dashboard, and a simple leads CRM. This starter provides those basics cleanly, so a new project starts from working foundations instead of a blank folder.

## What works now (v0.3)

- **Users table** migration — name, unique email, password hash, role (`admin` / `staff` / `customer`), status (`active` / `inactive`), timestamps
- **Demo accounts seeder** — one demo account per role (admin / staff / customer) so you can test role behaviour immediately after setup
- **Login / logout** — session-based auth with `password_hash` / `password_verify`, session ID regeneration on login, CSRF protection on the form
- **Protected dashboard** — redirects to `/login` when signed out; shows the signed-in user's name, email, role and status
- **Registration** — self-registered accounts are always customers; validation and unique-email checks included
- **Forgot / reset password** — random token, only its SHA-256 hash is stored, 1-hour expiry, single use; the forgot-password response never reveals whether an email is registered
- **Role permissions** — reusable `auth` and `admin` route filters; admin area returns 403 for staff/customers; deactivated users cannot sign in, and deactivation also ends existing sessions on the next protected request
- **Admin user management** — list with search, create, edit (including optional password reset), activate/deactivate, with guard rails so an admin cannot demote/deactivate themselves or the last active admin
- **Dashboard stats** — admins and staff see real counts from the users table (total, active, by role, new in last 7/30 days) and the latest 5 users; customers see only their own welcome card, never other users' data
- **Business settings** — admins edit business name, email, phone, address, timezone and currency; settings are stored in the database and the business name is used in the header, page titles and sign-in pages
- **Bootstrap 5 UI** — clean, mobile-responsive pages

Not built yet: leads CRM (arrives in v0.4 — the dashboard shows no lead numbers until then). That is a roadmap item below, not a hidden feature.

> **Password reset email:** reset links are emailed only when email is configured in `.env` (see `.env.example` — production needs real SMTP settings). In `development` environment only, the reset link is also shown on screen after submitting the forgot-password form so the flow can be tested without a mail server. That on-screen link never appears in production.

## Tech stack

- PHP 8.1+ (developed on PHP 8.3)
- CodeIgniter 4
- MySQL for production, SQLite3 for local development
- Bootstrap 5
- HTML / CSS / JavaScript

## Local setup

Requirements: PHP 8.1+ with `intl`, `mbstring`, `curl`, `xml`, `zip`, `sqlite3` (and `mysql` for production), plus Composer.

```bash
# 1. Install dependencies
composer install

# 2. Create your environment file (defaults to SQLite, zero setup)
cp .env.example .env

# 3. Create the database tables
php spark migrate

# 4. Seed the demo accounts (admin / staff / customer) and default business settings
php spark db:seed DatabaseSeeder

# 5. Run the local server
php spark serve
```

Then open http://localhost:8080 — you will be redirected to the login page.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| Staff | `staff@example.com` | `staff123` |
| Customer | `customer@example.com` | `customer123` |

> **Demo only.** Change these passwords or delete the demo accounts before any production use. Never deploy a site where these logins still work.

## Production (MySQL) notes

1. Create a MySQL database (for example `business_admin`) and a database user for it.
2. In your server's `.env` (never committed), comment out the SQLite block and set the MySQL block from `.env.example` with your real credentials. Set `CI_ENVIRONMENT = production` and your real `app.baseURL`.
3. Run `php spark migrate` on the server.
4. Do **not** run the demo seeder in production — or if you do for a first login, change the demo passwords immediately and remove the demo accounts afterwards.
5. Configure real SMTP email settings in `.env` (see `.env.example`) so password reset links can be emailed. Without email configuration, reset links cannot reach users in production.
6. Point your web server document root at the `public/` folder, and make `writable/` writable by the web server user.

## Roadmap

- [x] v0.1 — project skeleton, users schema, login/logout, protected dashboard, demo seed
- [x] v0.2 — roles & permissions, user management, registration, forgot/reset password
- [x] v0.3 — dashboard stats and settings
- [ ] v0.4 — leads CRM with search and CSV export
- [ ] v1.0 — demo seed data, setup guide with screenshots, first release

## Contributing

Issues and feedback are welcome, especially from developers building admin panels for small businesses. Please open an issue before starting a large change so work is not duplicated.

## Author

**Jagmeet Lal** — Software Developer, Toronto, Canada

- GitHub: https://github.com/jagmeetlal
- LinkedIn: https://www.linkedin.com/in/imjagmeetlal/

## License

MIT — see [LICENSE](LICENSE). Built on the [CodeIgniter 4 Application Starter](https://github.com/codeigniter4/appstarter).
