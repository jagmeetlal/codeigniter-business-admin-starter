# Changelog

All notable changes to the CodeIgniter Business Admin Starter. Versions follow the project roadmap (v0.1 → v1.0).

## v1.0.0 — 2026-12-21

First complete release.

- Production-mode screenshots in README and `docs/` (login, dashboard, users, settings, leads, lead detail, register)
- Full setup guide at `docs/SETUP.md` (SQLite local, MySQL production, go-live checklist, troubleshooting)
- `CONTRIBUTING.md` and GitHub issue templates (bug report, feature request)
- README completed: feature list, quick start, demo accounts with production warning, honest known-limits section

## v0.4 — 2026-12-21

- Leads CRM for admins and staff: add/edit leads, assign to active admin/staff, status pipeline (`new → contacted → qualified → won/lost`)
- Lead detail page with notes timeline and quick status change; only admins can delete leads
- Lead list search (name/email/phone), filter by status and assignee, pagination (20 per page)
- CSV export of filtered leads (capped at 5000 rows)
- Dashboard lead stats (total, new, won, by status) with real counts
- Demo leads seeder: 6 labelled demo leads with notes, seeded only when the leads table is empty

## v0.3 — 2026-12-21

- Dashboard stats: total/active users, users by role, new users in last 7/30 days, latest 5 users (admin/staff only)
- Business settings stored in the database (name, email, phone, address, timezone, currency), editable by admins
- Business name used in header, page titles and sign-in pages

## v0.2 — 2026-12-21

- Role permissions enforced (`admin` / `staff` / `customer`) with reusable route filters; deactivated users cannot sign in
- Admin user management: search, create, edit, activate/deactivate, with last-admin guard rails
- Registration (new accounts are customers)
- Forgot/reset password: hashed single-use tokens, 1-hour expiry, generic responses, SMTP email when configured, development-only on-screen reset link
- Demo accounts for all three roles

## v0.1 — 2026-12-21

- CodeIgniter 4 skeleton with Bootstrap 5 UI (vendored locally)
- Users table migration and demo admin seeder
- Login/logout with CSRF protection and session regeneration
- Protected dashboard
- SQLite for local development, MySQL configuration documented for production
