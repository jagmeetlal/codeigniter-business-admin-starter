# CodeIgniter Business Admin Starter

A practical admin-panel starter for small service businesses, built with **PHP, CodeIgniter 4 and MySQL** (SQLite for zero-setup local development). Login, roles, user management, a dashboard with real stats, business settings, and a leads CRM — the admin basics small businesses keep rebuilding, in one clean starter.

> **Status: v1.0.** First complete release: authentication, role permissions, admin user management, registration, forgot/reset password, dashboard stats, business settings, and a leads CRM with notes, search/filter and CSV export. See [Known limits](#known-limits) before production use, and [docs/SETUP.md](docs/SETUP.md) for the full setup guide.

## Screenshots

![Login screen](docs/login.png)

![Dashboard screen](docs/dashboard.png)

![Leads CRM screen](docs/leads.png)

More: [admin users](docs/users.png) · [business settings](docs/settings.png) · [lead detail](docs/lead-detail.png) · [register](docs/register.png)

## Why this exists

Small businesses — immigration consultants, education agents, clinics, local services — keep rebuilding the same admin basics: login, staff roles, a dashboard, and a simple leads CRM. This starter provides those basics cleanly, so a new project starts from working foundations instead of a blank folder.

## Features

- **Authentication** — login/logout with `password_hash` / `password_verify`, session ID regeneration on login, CSRF protection; registration (self-registered accounts are always customers); forgot/reset password with hashed, single-use, 1-hour tokens that never reveal whether an email is registered
- **Role permissions** — `admin` / `staff` / `customer` roles enforced by reusable route filters; admin area returns 403 for staff/customers; deactivated users cannot sign in and lose existing sessions on the next protected request
- **Admin user management** — search, create, edit (including optional password reset), activate/deactivate, with guard rails so an admin cannot demote/deactivate themselves or the last active admin
- **Dashboard** — admins and staff see real counts (users total/active/by role/new in 7/30 days; leads total/new/won/by status) and the latest 5 users; customers see only their own welcome card, never other users' data or internal leads
- **Leads CRM** — admins and staff manage leads (name, email, phone, source, status pipeline `new → contacted → qualified → won/lost`, assigned to an active admin/staff user); list with search by name/email/phone, filter by status and assignee, pagination (20 per page); lead detail page with a notes timeline and quick status change; only admins can delete leads; customers cannot access leads at all (403)
- **CSV export** — download the filtered lead list as `leads-YYYY-MM-DD.csv` (same filters, capped at 5000 rows)
- **Business settings** — admins edit business name, email, phone, address, timezone and currency; stored in the database, business name used in the header, page titles and sign-in pages
- **Demo seed data** — one demo account per role and 6 clearly labelled demo leads, so role behaviour and the CRM can be tested immediately after setup
- **Bootstrap 5 UI** — clean, mobile-responsive pages, vendored locally (no CDN dependency)

## Quick start (local, SQLite)

Requirements: PHP 8.1+ with `intl`, `mbstring`, `curl`, `xml`, `zip`, `sqlite3`, plus Composer.

```bash
composer install
cp .env.example .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Then open http://localhost:8080 — you will be redirected to the login page.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| Staff | `staff@example.com` | `staff123` |
| Customer | `customer@example.com` | `customer123` |

> **Demo only.** Change these passwords or delete the demo accounts before any production use. Never deploy a site where these logins still work. The seeded demo leads (names start with "Demo Lead") are demo data too — delete them before real use.

## Production (MySQL)

1. Create a MySQL database and user, point your web server document root at `public/`, make `writable/` writable by the web server.
2. In the server `.env` (never committed): set `CI_ENVIRONMENT = production`, your real `app.baseURL`, and the MySQL block from `.env.example` with real credentials.
3. Run `php spark migrate`. Do **not** run the demo seeder in production — or change the demo passwords immediately and remove demo accounts/leads afterwards.
4. Configure real SMTP email in `.env` so password reset links can be emailed.

Full step-by-step guide, production checklist and troubleshooting: [docs/SETUP.md](docs/SETUP.md).

## Tech stack

- PHP 8.1+ (developed on PHP 8.3)
- CodeIgniter 4
- MySQL for production, SQLite3 for local development
- Bootstrap 5
- HTML / CSS / JavaScript

## Known limits

- **Password reset email needs SMTP config** in `.env` (see `.env.example`). Without it, reset links cannot reach users in production. In `development` environment only, the reset link is shown on screen after submitting the forgot-password form for local testing — that never happens in production.
- **No email verification** on registration and **no login rate-limiting** yet — add both before exposing registration publicly at scale.
- **MySQL path live-tested on MariaDB 10.11** (MySQL-compatible): migrations, seeders, login, dashboard, leads CRM, user management, settings and CSV export verified Dec 2026. Development was done on SQLite; reports from Oracle MySQL users are still very welcome.
- No lead import, follow-up reminders, or email/SMS sending to leads yet (see What's next).
- CSV export is capped at 5000 rows; lead search is simple LIKE matching.

## Roadmap

- [x] v0.1 — project skeleton, users schema, login/logout, protected dashboard, demo seed
- [x] v0.2 — roles & permissions, user management, registration, forgot/reset password
- [x] v0.3 — dashboard stats and settings
- [x] v0.4 — leads CRM with search and CSV export
- [x] v1.0 — demo seed data, setup guide with screenshots, first release

### What's next (ideas, not promised)

- Lead CSV import
- Follow-up reminders / due dates on leads
- Email notifications (new lead assigned, password reset already supported via SMTP)
- Email verification and login rate-limiting

## Contributing

Issues and feedback are welcome, especially from developers building admin panels for small businesses. See [CONTRIBUTING.md](CONTRIBUTING.md) — please open an issue before starting a large change so work is not duplicated.

## Author

**Jagmeet Lal** — Software Developer, Toronto, Canada

- GitHub: https://github.com/jagmeetlal
- LinkedIn: https://www.linkedin.com/in/imjagmeetlal/

## License

MIT — see [LICENSE](LICENSE). Built on the [CodeIgniter 4 Application Starter](https://github.com/codeigniter4/appstarter).
