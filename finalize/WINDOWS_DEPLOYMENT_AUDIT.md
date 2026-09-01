# VICOBA Digital Management System — Windows Deployment Audit Report

**Date:** 2026-08-07
**Application:** VICOBA Digital Management System (Laravel 10.50.2, PHP ^8.1, MySQL/MariaDB)
**Purpose:** Verify the project ships to a Windows machine (XAMPP) and installs cleanly: `composer install`, DB setup, seed, scheduler, and frontend all error-free.

---

## 1. Executive Summary

The package `windows/vikoba-project.zip` was rebuilt and **verified end-to-end by simulating the exact Windows/XAMPP flow on a scratch copy**: extract -> `composer install` -> `key:generate` -> `storage:link` -> `migrate:fresh --seed` -> `php artisan serve`. Login works (`rehema@gmail.com` / `password` -> `302` to `/chairperson/dashboard` -> `200` "Chairperson Dashboard").

Two deployment-breaking defects were found and fixed during this audit:

1. **`public/storage` shipped as a real directory** (the dev-machine symlink was dereferenced by `zip`), so `php artisan storage:link` would fail on Windows and uploaded files (profile photos, chat attachments) would not be web-accessible. It also leaked 4 dev profile photos into the package.
2. **`storage/framework/{sessions,cache,views,testing}` and `storage/logs` shipped empty/nonexistent** (their `.gitignore` placeholder files were excluded), causing a hard `500` on session writes (login) in a clean install. The `.gitignore` placeholders are now included so the directories exist on the target.

---

## 2. Environment Tested

| Component  | Version used (Linux) | Windows target (XAMPP) |
|------------|----------------------|-------------------------|
| PHP        | 8.5.8                | 8.1+ (recommended 8.2/8.3) |
| Composer   | 2.10.2               | 2.x                     |
| MariaDB    | 10.x on 3306         | MariaDB 10.5+ / MySQL 8.0 |
| Node.js    | v25.9.0              | 18+                     |
| npm        | 11.12.1              | 9+                      |

Composer dependencies pinned to the tested `composer.lock` (no risky upgrades for shipping):

- `maatwebsite/excel` `^3.1`
- `phpoffice/phpspreadsheet` `^1.30`
- `simplesoftwareio/simple-qrcode` `^4.0`

---

## 3. Issues Found & Resolved

| # | Issue | Impact | Fix |
|---|-------|--------|-----|
| 1 | `public/storage` (symlink on dev) zipped as a real directory | `storage:link` fails on Windows; uploaded-file URLs broken; dev photos leaked | Exclude `public/storage/*` from the zip; target machine runs `php artisan storage:link` to create the junction |
| 2 | `storage/framework/*` and `storage/logs/*` runtime files excluded along with their `.gitignore` placeholders | Empty install had no `sessions/` dir -> `500` on session write (login broken) | Ship the `.gitignore` placeholder files so the directories exist |
| 3 | `composer.json` constraints out of sync with the working lock (excel 4.x / phpspreadsheet 3.x requested) | `composer install` would pull untested majors | Set to `^3.1`, `^1.30`, `^4.0` and re-synced the lock (`composer update --lock`) |
| 4 | Seeded members/leaders missing `activated_at` | Loan eligibility checks (4-week rule) rejected demo users; 7 tests failed | `GroupSeeder` now sets `activated_at => now()->subWeeks(8)`; same applied in the loan test features |
| 5 | PHP 8.5 deprecation: `PDO::MYSQL_ATTR_SSL_CA` on drivers without it | Deprecation warnings/log noise | Guarded with `defined('PDO\Mysql::ATTR_SSL_CA')` in `config/database.php` |
| 6 | `.env.windows` missing Sanctum stateful domain | API cookie auth broken on `localhost:8000` | Added `SANCTUM_STATEFUL_DOMAINS=localhost:8000` |
| 7 | `windows/README_DEPLOYMENT.md` listed wrong demo credentials | Confusion for the operator | Corrected to actual seeded accounts |
| 8 | `windows/stop.bat` used `!FOUND!` without delayed expansion | Stop script failed silently | Added `setlocal EnableDelayedExpansion` |
| 9 | `windows/start.bat` assumed prebuilt frontend | Blank page if `public/build/manifest.json` missing | Added check + `npm run build` fallback |
| 10 | Old zip (Jul 25) was stale and missing `.env.example` | `setup.bat` depends on `.env.example` | Rebuilt from current source |
| 11 | Zip leaked root `.env` and runtime artifacts | Secrets shipped | Exclude root `.env`, `.env.windows`, `.phpunit.result.cache`; keep `.env.example` and `windows/.env.windows` |

---

## 4. Package Contents

`windows/vikoba-project.zip` (rebuilt 2026-08-07, ~6.8 MB, 582 files).

**Included:** full application source, `composer.json`/`composer.lock`, `package.json` + `package-lock.json`, `vite.config.js`, `tailwind.config.js`, prebuilt `public/build/` assets, all migrations/seeders, `windows/` scripts and guides, `finalize/` audit report, `docker/` config.

**Excluded (by design):**
- `vendor/`, `node_modules/` (installed on the target)
- Root `.env` (secrets), root `.env.windows`, `.phpunit.result.cache`
- `public/storage/*` (created by `storage:link`)
- `storage/app/public/*` contents (upload data) — placeholder `.gitignore` retained
- `storage/framework/*` runtime files — placeholder `.gitignore` files retained so dirs exist
- `storage/logs/*` runtime logs — placeholder retained
- `bootstrap/cache/*.php`
- Dev documentation folders (`.docs`, `.docso2`, `improments`, `instructions`, `new-docs`, `version2/`)
- The zip itself (no nesting)

---

## 5. Verification Results

| Check | Result |
|-------|--------|
| `composer install` from clean zip | PASS (86 packages) |
| `composer validate` | PASS |
| `php artisan key:generate` | PASS |
| `php artisan storage:link` | PASS (now that `public/storage` is absent) |
| `php artisan migrate:fresh --seed` | PASS (75 migrations/seed steps, 0 errors) |
| Login `rehema@gmail.com` / `password` | PASS (302 -> dashboard, 200 render) |
| Feature/unit test suite | **126 passed, 0 failed, 0 deprecated** (was 7 failed) |
| `route:list` | 214 routes registered |
| `schedule:list` | 7 scheduled commands |
| QR export | PASS |
| PDF export (dompdf) | PASS |
| Excel export (`MembersExport`) | PASS |
| `config:cache` | PASS |
| Loan flow (apply -> pending, eligibility limits) | PASS via tinker on seeded data |

Demo accounts (password for all: **`password`**):

| Role | Email |
|------|-------|
| Chairperson | `rehema@gmail.com` |
| Treasurer | `asha@gmail.com` |
| Secretary | `juma@gmail.com` |
| Member | `neema@gmail.com` |
| 19 additional members | `baraka@gmail.com`, `amina@gmail.com`, ... |

---

## 6. Windows Runbook (condensed)

1. Extract `vikoba-project.zip` to `C:\xampp\htdocs\vikoba`.
2. Double-click `windows\setup.bat` — checks PHP/Composer/Node, writes `.env` from `.env.windows`, creates DB, runs migrations, seeds, builds assets.
3. Start the app with `windows\start.bat` (falls back to `npm run build` if assets are missing); stop with `windows\stop.bat`.
4. Open `http://localhost:8000` and log in with a demo account.
5. Install the scheduler with `windows\install-scheduler.bat` (runs `php artisan schedule:work` on logon so backups/notifications run).
6. Backup database with `php artisan app:database-backup` (see `config/database.php` / `DatabaseBackup.php` for the Windows `mysqldump` path).

Full details: `windows/DEPLOYMENT_GUIDE.md`.

---

## 7. Known Non-Blockers & Notes

- **Security advisories:** 3 advisories ignored for `laravel/framework` 10.50.2 (medium/high severity, all require local file access or artisan context). Acceptable for a LAN/local-hosted VICOBA deployment; review before any public hosting.
- **`SESSION_DOMAIN`:** `.env.example` sets `SESSION_DOMAIN=localhost` — auth breaks if the app is opened via `127.0.0.1` or a LAN IP instead of `localhost`. `windows/.env.windows` correctly omits it (host-only cookies), so the documented `http://localhost:8000` flow is unaffected.
- **Default XAMPP DB:** `setup.bat` uses root/no-password by default; change credentials in `.env` before exposing beyond localhost.
- **Uploads:** profile photos and chat attachments land in `storage/app/public/` and are served via the `public/storage` link created at setup.

---

## 8. Final Sign-off Checklist

- [x] Zip contains `.env.example` and `windows/.env.windows`
- [x] Zip contains no `.env`, vendor, node_modules, dev data, or dev-doc folders
- [x] `public/storage` absent (link created at setup)
- [x] Storage placeholder dirs present (`storage/framework/*`, `storage/logs`)
- [x] Clean-install simulation: install, migrate, seed, login — all PASS
- [x] Test suite 126/126 green
- [ ] Deploy on Windows/XAMPP and confirm `http://localhost:8000` + scheduler
