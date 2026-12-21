# Contributing

Thanks for your interest in the CodeIgniter Business Admin Starter. Issues, feedback and pull requests are welcome — especially from developers building admin panels for small businesses.

## Before you start

- For a large change or new feature, please open an issue first so work is not duplicated and the direction can be agreed.
- Small fixes (typos, bugs, docs) can go straight to a pull request.
- If you tested on MySQL, please say so in your issue/PR — the author develops on SQLite, so MySQL reports are especially valuable.

## Local setup

```bash
composer install
cp .env.example .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Demo logins: `admin@example.com` / `admin123`, `staff@example.com` / `staff123`, `customer@example.com` / `customer123` (demo only).

## Guidelines

- Keep the zero-setup SQLite local experience working; production targets MySQL. Use portable column types in migrations (no SQLite-only or MySQL-only SQL) and foreign keys where relationships exist.
- Every form needs CSRF protection; every protected route needs the right role filter (`auth`, `staff`, `admin`). Customers must never see internal data (leads, other users).
- Never commit `.env`, real passwords, API keys, or a database file. Demo credentials must stay clearly labelled demo-only.
- Match the existing code style: CodeIgniter 4 conventions, Bootstrap 5 views, validation in models/controllers with clear error messages.
- Test your change end to end: fresh `php spark migrate` + seed on SQLite, then click through the affected flow as each relevant role (admin/staff/customer).
- Update `README.md` and `CHANGELOG.md` when behaviour or setup steps change.

## Reporting bugs

Use the bug report template. Include your PHP version, database (SQLite/MySQL + version), steps to reproduce, and what you expected vs what happened. Please do not include real passwords or customer data in issues.
