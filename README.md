# CodeIgniter Business Admin Starter

A practical admin-panel starter for small service businesses, built with **PHP, CodeIgniter 4 and MySQL** (SQLite for zero-setup local development).

> **Status: v0.1 in development.** The first slice works: database schema, demo admin seed, login/logout, and a protected dashboard. It is not production-ready yet — see the roadmap below.

![Login screen](docs/login.png)

![Dashboard screen](docs/dashboard.png)

## Why this exists

Small businesses — immigration consultants, education agents, clinics, local services — keep rebuilding the same admin basics: login, staff roles, a dashboard, and a simple leads CRM. This starter provides those basics cleanly, so a new project starts from working foundations instead of a blank folder.

## What works now (v0.1)

- **Users table** migration — name, unique email, password hash, role (`admin` / `staff` / `customer`), status (`active` / `inactive`), timestamps
- **Demo admin seeder** — one demo account so you can sign in immediately after setup
- **Login / logout** — session-based auth with `password_hash` / `password_verify`, session ID regeneration on login, CSRF protection on the form
- **Protected dashboard** — redirects to `/login` when signed out; shows the signed-in user's name, email, role and status
- **Bootstrap 5 UI** — clean, mobile-responsive login and dashboard pages

Not built yet: registration, forgot password, roles/permissions enforcement, user management, leads CRM, settings. Those are roadmap items below, not hidden features.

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

# 4. Seed the demo admin account
php spark db:seed DemoAdminSeeder

# 5. Run the local server
php spark serve
```

Then open http://localhost:8080 — you will be redirected to the login page.

### Demo login

| Email | Password |
|---|---|
| `admin@example.com` | `admin123` |

> **Demo only.** Change this password or delete the demo account before any production use. Never deploy a site where this login still works.

## Production (MySQL) notes

1. Create a MySQL database (for example `business_admin`) and a database user for it.
2. In your server's `.env` (never committed), comment out the SQLite block and set the MySQL block from `.env.example` with your real credentials. Set `CI_ENVIRONMENT = production` and your real `app.baseURL`.
3. Run `php spark migrate` on the server.
4. Do **not** run the demo seeder in production — or if you do for a first login, change the demo password immediately and remove the account afterwards.
5. Point your web server document root at the `public/` folder, and make `writable/` writable by the web server user.

## Roadmap

- [x] v0.1 — project skeleton, users schema, login/logout, protected dashboard, demo seed
- [ ] v0.2 — roles & permissions, user management
- [ ] v0.3 — dashboard stats and settings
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
