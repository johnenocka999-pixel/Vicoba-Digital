# 🚀 VICOBA Digital Management System (VDMS)

> A web-based **Village Community Bank (VICOBA)** management platform that digitalizes savings, loans, contributions, meetings, and group finances for informal community banking groups in Tanzania.

![Laravel 10](https://img.shields.io/badge/Laravel-10-red)
![PHP ^8.1](https://img.shields.io/badge/PHP-%5E8.1-8892BF)
![MySQL](https://img.shields.io/badge/Database-MySQL%2FMariaDB-4479A1)
![Tailwind CSS 3](https://img.shields.io/badge/Tailwind%20CSS-3-38BDF8)
![Sanctum](https://img.shields.io/badge/Auth-Laravel%20Sanctum-6B8E36)
![Tests](https://img.shields.io/badge/Tests-126%20passed%20%E2%80%A2%20293%20assertions-22c55e)
![Docker](https://img.shields.io/badge/Docker-ready-2496ED)

---

## 📖 Overview

VICOBA groups are informal savings-and-credit communities that help low-income members build savings and access small loans. Traditionally, these groups manage everything on paper — a process that is slow, error-prone, and difficult to audit.

**VDMS** replaces manual record-keeping with a role-based digital platform that automates contributions, loan processing, financial tracking, meetings, and reporting. It is built for a **single VICOBA group** with four active roles:

| Role          | Responsibility                                      |
| ------------- | --------------------------------------------------- |
| 👨‍💼 Chairperson | Oversee members, groups, rules, approvals, settings |
| 💰 Treasurer   | Record financial transactions, disburse loans       |
| 📝 Secretary   | Manage meetings, minutes, notices                   |
| 👤 Member      | Save, borrow, repay, track personal finances        |

The system was developed as a **Final Year Project** and is deployed-ready via Docker as well as a Windows/XAMPP setup.

---

## 🧩 Problem Statement

Manual VICOBA record-keeping suffers from:

- Loss of records and calculation errors
- Lack of transparency and weak fraud detection
- Delayed loan processing with no installment tracking
- No audit trail for financial decisions
- No automated reminders, penalties, or recurring tasks
- Difficulty generating reports for stakeholders

VDMS addresses these problems with automation, role-based access control, an immutable financial ledger, and a complete audit trail.

---

## 🎯 Objectives

### Main Objective
To develop a web-based system that digitalizes VICOBA operations with automation, transparency, and accountability.

### Specific Objectives
1. Design a role-based architecture with Chairperson, Treasurer, Secretary, and Member roles
2. Build a contribution engine (weekly + social fund + bulk + recurring)
3. Implement loan management with approval workflow and amortization schedules
4. Create a double-entry–inspired financial ledger as the source of truth
5. Provide an immutable audit trail for critical actions
6. Generate downloadable PDF and CSV reports
7. Distribute dividends proportional to member savings
8. Send multi-channel notifications (in-app, email, desktop, broadcast)
9. Support English and Swahili
10. Expose a REST API for future mobile integration
11. Automate late-payment penalties and recurring contributions
12. Manage meetings with attendance, agenda items, and action tasks
13. Track personal savings goals
14. Provide Docker and Windows deployment paths

---

## ✨ Key Features

### 💳 Core Financial Modules
- **Contributions** — weekly & social fund records, bulk entry, recurring auto-creation, CSV/Excel export
- **Loans** — application, approval workflow, disbursement, partial/full repayment, **amortization schedules**, interest calculation, **guarantor requests**, CSV/Excel export
- **Ledger** — immutable double-entry–inspired ledger with `balance_before` / `balance_after` snapshots; prevents negative balances; CSV export
- **Fines** — penalties for late contributions, missed meetings, and late repayments, with Excel export
- **Dividends** — calculate and distribute group profit proportionally by member savings
- **Member Withdrawal** — self-service exit with net payout that deducts outstanding loan balances
- **Savings Goals** — per-member goals with live progress bars
- **Lipa Namba** — settlement-style mobile payment records (simulated)

### 🗂️ Administration
- **User Management** — CRUD with role assignment, member activation, CSV export
- **Membership** — join requests with self-submitted payment, approval workflow, and pending-state handling
- **Group Management** — single-group mode, member add/remove, **group rules** editor
- **Role Management** — assign and manage roles
- **Meetings** — scheduling, attendance (manual + **QR check-in**), minutes, reorderable **agenda items**, assignable **action tasks**, PDF export
- **Notices** — group announcements published to all members
- **System Settings** — database-driven settings UI (loan rates, fines, notification toggles)

### 📊 Monitoring & Reporting
- **4 role-based dashboards** with Chart.js visualizations and financial summaries
- **Reports** — group statement, member statement, loan report, loan aging, overdue repayments, fines, attendance, profit & loss, financial statement, member passbook (PDF + CSV + HTML)
- **Member Statement** — per-member financial statement and PDF passbook
- **Audit Logs** — immutable trail of actions with before/after state, CSV export
- **Notifications** — in-app list with smart polling, desktop notifications, queued branded email, optional WebSocket broadcast, per-user preferences

### 💬 Communication
- **Group Chat** — persistent messaging, typing indicators, emoji reactions, reply-to quoting, emoji picker
- **Personal Chat (Inbox)** — one-to-one conversations between members

### 🌍 Platform
- **English / Swahili** language toggle (session-based, works on guest pages too)
- **Dark mode** persisted in `localStorage`
- **REST API v1** protected by Laravel Sanctum
- **Automated schedules** — recurring contributions, late penalties, meeting and fine reminders, notification cleanup, database backup
- **Docker deployment** — multi-stage build (Nginx + PHP-FPM + Supervisor) with MySQL and Mailpit
- **Windows/XAMPP scripts** — `setup.bat`, `start.bat`, `stop.bat`, `reset.bat`

---

## 🛠️ Technology Stack

| Layer          | Technology                                                          |
| -------------- | ------------------------------------------------------------------- |
| Backend        | Laravel 10 (`10.50.2`), PHP `^8.1`                                  |
| Frontend       | Blade, Tailwind CSS 3, Alpine.js, Chart.js 4                         |
| Database       | MySQL 8+ / MariaDB                                                  |
| Authentication | Laravel Sanctum (session + API tokens)                              |
| PDF            | barryvdh/laravel-dompdf                                             |
| Excel / CSV    | maatwebsite/excel, phpoffice/phpspreadsheet                         |
| QR Codes       | simplesoftwareio/simple-qrcode (meeting check-in)                   |
| Real-time      | Laravel Echo + Pusher (optional, falls back to polling)             |
| HTTP Client    | guzzlehttp/guzzle                                                    |
| Queue / Jobs   | Database queue (default `sync`)                                     |
| Frontend Build | Vite 5                                                              |
| Testing        | PHPUnit 10                                                          |
| Deployment     | Docker + Docker Compose, or Windows XAMPP                           |

---

## 🏗️ System Architecture

```mermaid
flowchart TD
    subgraph Presentation
        A[Landing / Auth Pages] --> AB[Role-Based App Layout]
        AB --> D1[Dashboard]
        AB --> M1[Dashboards: Chairperson / Treasurer / Secretary / Member]
    end

    subgraph App["Application (Laravel)"]
        C[Controllers]
        C --> S[Services - business logic]
        S --> R[Repositories - data access]
        S --> E[Events]
        E --> L[Listeners]
        L --> LG[LedgerService]
        L --> AU[AuditService]
        L --> NO[NotificationService]
    end

    subgraph DataStore["Data"]
        DB[(MySQL / MariaDB)]
        CACHE[(File Cache / Session)]
        QUE[(Database Queue)]
    end

    Presentation --> C
    R --> DB
    NO --> QUE
    QUE --> EMAIL[Queued Email]
    NO --> PUSH[Pusher Broadcast - optional]
```

**Layered design** — Controllers handle HTTP only; business logic lives in `Services`; data access lives in `Repositories`. Financial actions are event-driven and flow through the immutable ledger and audit services.

---

## 📂 Project Structure

```text
vikoba/
├── app/
│   ├── Console/Commands/         # 7 Artisan commands (backup, reminders, penalties, ...)
│   ├── Enums/                    # NotificationType
│   ├── Events/                   # ContributionCreated, LoanApproved, NotificationCreated
│   ├── Exports/                  # Maatwebsite/Excel & CSV exporters
│   ├── Helpers/                  # ApiResponse, shared helpers
│   ├── Http/
│   │   ├── Controllers/          # Web + Api controllers
│   │   ├── Middleware/           # CheckRole, CheckMembership, SetLocaleFromSession
│   │   ├── Requests/             # Form Request validation
│   │   └── Resources/            # API JSON Resources (8)
│   ├── Listeners/                # Ledger, audit, notification listeners
│   ├── Mail/                     # NotificationMail (queued, branded)
│   ├── Models/                   # 30 Eloquent models
│   ├── Policies/                 # Group, Loan, WithdrawalRequest policies
│   ├── Repositories/             # Data-access abstraction
│   └── Services/                 # Business logic (Loan-, Ledger-, Audit-, ...)
├── bootstrap/
├── config/                       # Laravel configuration
├── database/
│   ├── migrations/               # 55 migration files
│   └── seeders/                  # 23 seeders incl. demo data
├── docker/                       # nginx.conf, supervisord.conf
├── lang/
│   ├── en/messages.php           # English strings
│   └── sw/messages.php           # Swahili strings
├── public/                       # Web root (vite build output)
├── resources/
│   ├── css/                      # Tailwind
│   ├── js/                       # app.js, bootstrap.js (Alpine, Echo)
│   └── views/                    # Blade templates (layouts, dashboards, modules)
├── routes/
│   ├── web.php                   # All web routes + role middleware
│   ├── api.php                   # Sanctum-protected REST API v1
│   ├── channels.php              # Broadcast channels
│   └── console.php
├── tests/
│   ├── Feature/                  # 18 test files
│   └── Unit/                     # 7 test files
├── windows/                      # XAMPP helper scripts
├── .env.example
├── artisan
├── composer.json
├── Dockerfile
├── docker-compose.yml
├── package.json
├── tailwind.config.js
└── vite.config.js
```

> Supporting folders `.docs/`, `.docso2/`, `new-docs/`, `instructions/`, and `version2/` contain project specifications, reports, and earlier prototype workspaces.

---

## ⚙️ Requirements

- PHP `^8.1` (Composer platform config targets `8.2`; the Docker image uses PHP 8.2)
- Composer 2.x
- MySQL 8.0+ or MariaDB 10.5+ (or SQLite for automated tests)
- Node.js 18+ and npm
- PHP extensions: `pdo_mysql`, `mbstring`, `xml`, `zip`, `bcmath` (GD/Imagick recommended for QR/PDF image support)
- Optionally: Docker + Docker Compose, or XAMPP on Windows

---

## 🚀 Installation

### Option A — Local Development (Linux / macOS)

```bash
# 1. Clone the repository
git clone <repository-url>
cd vikoba

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install

# 4. Configure environment
cp .env.example .env
#   Edit .env and set your database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# 5. Generate the application key
php artisan key:generate

# 6. Run migrations and seed demo data
php artisan migrate --seed

# 7. Link storage for uploads
php artisan storage:link

# 8. Build frontend assets
npm run build

# 9. Start the development server
php artisan serve

# 10. (Optional) Process queued email in the background
php artisan queue:work
```

Visit **`http://localhost:8000`** — the landing page loads.

### Option B — Docker

```bash
# 1. Configure environment
cp .env.example .env
#   Set APP_KEY (or leave blank and run: docker compose run --rm app php artisan key:generate --show)

# 2. Build and start the stack (app + MySQL + Mailpit)
docker compose up -d --build

# 3. Run migrations and seeders inside the container
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link

# 4. Build frontend assets if not present in the image
docker compose exec app npm install
docker compose exec app npm run build
```

- App: `http://localhost` (or `APP_PORT` if customized)
- Mailpit UI: `http://localhost:8025`

### Option C — Windows / XAMPP

The `windows/` folder ships helper scripts for a local XAMPP setup. `composer.phar` and a Node bundle are included for offline use.

```bat
:: Set up .env, install dependencies, migrate, seed
setup.bat

:: Start the dev server
start.bat

:: Stop the dev server
stop.bat

:: Reset database and seed again
reset.bat

:: Register scheduled tasks
install-scheduler.bat
```

---

## 🔧 Configuration

Copy `.env.example` to `.env` and adjust the settings below. **Never commit real credentials.**

```env
# Application
APP_NAME="VICOBA Digital Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (MySQL / MariaDB)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vikoba
DB_USERNAME=root
DB_PASSWORD=

# Mail (default "log" writes to storage/logs/laravel.log; use smtp + Mailpit to view real mail)
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@vikoba.local"

# Backup (vicoba:backup command)
BACKUP_DISK=local
BACKUP_RETENTION=30
MYSQLDUMP_PATH=              # e.g. C:\xampp\mysql\bin\mysqldump.exe on Windows

# Sanctum SPA cookie auth
SANCTUM_STATEFUL_DOMAINS=localhost:8000

# Pusher / Echo (optional — used only for real-time broadcasts)
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_CLUSTER=mt1
```

| Variable                | Purpose                                            |
| ----------------------- | -------------------------------------------------- |
| `DB_*`                  | Database connection                                |
| `MAIL_*`                | Email delivery (`log` = no SMTP required)          |
| `BACKUP_*`              | Backup disk and retention policy                   |
| `MYSQLDUMP_PATH`        | Path to `mysqldump` for the backup command         |
| `SANCTUM_STATEFUL_DOMAINS` | Comma-separated domains allowed for SPA auth    |
| `PUSHER_*`              | Optional WebSocket broadcast credentials           |

---

## 👤 Demo Credentials

The seeders create a realistic dataset for the **Upendo VICOBA Group**: 3 leadership officers, 20 active members, plus pending/approved/rejected join-request applicants, 10 weeks of contribution history, loans with amortization schedules, audit logs, notifications, savings goals, meetings, and chat history — so the system feels live from first login.

| Role         | Email            | Password |
| ------------ | ---------------- | -------- |
| Chairperson  | `rehema@gmail.com` | `password` |
| Treasurer    | `asha@gmail.com`   | `password` |
| Secretary    | `juma@gmail.com`   | `password` |
| Member       | `neema@gmail.com`  | `password` |

Additional members use `<firstname>@gmail.com` (e.g. `baraka@gmail.com`, `amina@gmail.com`). Demo passwords are stored with `Hash::make()` in the seeder — change them before any real use.

---

## 🧭 Usage

Typical workflows by role:

**Member**
1. Register (or log in with a demo account)
2. Contribute weekly / social fund savings
3. Apply for a loan and track repayments via the amortization schedule
4. Set savings goals and monitor progress
5. Browse statements, notices, and chat with the group

**Treasurer**
1. Record individual or bulk contributions
2. Disburse approved loans, record repayments, and issue fines
3. Review the ledger and export CSV/Excel
4. Calculate and distribute dividends

**Secretary**
1. Schedule meetings, record attendance and minutes
2. Manage agenda items and action tasks
3. Publish notices

**Chairperson**
1. Manage users, roles, and membership join requests
2. Approve/reject loans and social fund disbursements
3. Manage group rules and system settings
4. Review audit logs and all reports

---

## 🗄️ Database

- **Technology:** MySQL / MariaDB (SQLite `:memory:` for the automated test suite)
- **Migrations:** 55 files defining all tables, foreign keys, and indexes
- **Seeding:** `php artisan migrate --seed` loads roles, users, a group, contributions, loans, repayments, ledger entries, meetings, fines, notices, notifications, chat, and more

### Core entities (ER diagram)

```mermaid
erDiagram
    USER ||--o{ ROLE : has
    USER ||--o{ GROUP_MEMBER : "belongs to"
    GROUP ||--o{ GROUP_MEMBER : has
    USER ||--o{ CONTRIBUTION : makes
    GROUP ||--o{ CONTRIBUTION : receives
    USER ||--o{ LOAN : "takes"
    LOAN ||--o{ LOAN_REPAYMENT : has
    LOAN ||--o{ LOAN_AMORTIZATION : has
    LOAN ||--o{ LOAN_GUARANTOR : has
    MEETING ||--o{ ATTENDANCE : "records"
    USER ||--o{ TRANSACTION_LEDGER : "ledger entry"
    USER ||--o{ AUDIT_LOG : "audited"
    USER ||--o{ NOTIFICATION : receives
```

---

## 🔐 Security

Authenticated mechanisms present in the implementation:

- **Authentication** — Laravel Sanctum (web sessions + API tokens), custom auth controllers
- **Rate limiting** — login throttled (`10/min` web, `5/min` API), registration `3/hour`
- **Authorization** — role middleware (`role:chairperson`, `role:treasurer`, ...) and Laravel Policies (`GroupPolicy`, `LoanPolicy`, `WithdrawalRequestPolicy`)
- **Membership enforcement** — `membership.active` middleware blocks pending/inactive members
- **Password security** — `Hash::make()` / bcrypt, password change & reset flows with CSRF protection (Laravel defaults)
- **Validation** — Form Request + controller-level validation on all input
- **Financial integrity** — immutable ledger with balance snapshots; no negative balances
- **Data isolation** — members only see their own financial records (`?mine=1` filters)
- **Audit trail** — every critical action is logged with before/after JSON state

---

## 🧪 Testing

```bash
php artisan test
```

**Currently — 126 tests passing, 293 assertions.**

| Suite                 | Coverage area                                                        |
| --------------------- | -------------------------------------------------------------------- |
| Feature (18 files)    | API auth flows, contributions & dividends, loans + amortization, fines, meetings & agenda, join requests, social fund disbursements, withdrawals, chat, group rules, HTTP routes |
| Unit (7 files)        | AuditService, LedgerService, NotificationService, repositories, role permissions, i18n coverage |

The test suite uses SQLite `:memory:` (`phpunit.xml`) and runs without external services.

---

## 📡 API Documentation

Base URL: `/api/v1` — all resource routes require a Sanctum bearer token.

| Method | Endpoint                  | Auth   | Description                          |
| ------ | ------------------------- | ------ | ------------------------------------ |
| POST   | `/auth/login`             | —      | Login, returns a Sanctum token       |
| POST   | `/auth/register`          | —      | Register as a member                 |
| POST   | `/auth/logout`            | ✅     | Revoke the current token             |
| GET    | `/users`, `/users/{id}`   | ✅     | List / single user with relations    |
| GET    | `/groups`, `/groups/{id}` | ✅     | List / single group with members     |
| GET    | `/contributions`, `/contributions/{id}` | ✅ | Contributions          |
| GET    | `/loans`, `/loans/{id}`   | ✅     | Loans with repayments                |
| GET    | `/ledger`                 | ✅     | Paginated ledger entries             |
| GET    | `/audit-logs`             | ✅     | Paginated audit logs                 |
| GET    | `/notifications`          | ✅     | Current user's notifications         |

---

## 🧑‍💻 Development

```bash
# Start Vite dev server for hot-reloading frontend assets
npm run dev

# Rebuild production assets
npm run build

# Run automated tests
php artisan test

# Reset the demo database
php artisan migrate:fresh --seed

# Artisan command examples
php artisan vicoba:backup --compress --keep=30
php artisan vicoba:remind-meetings
php artisan vicoba:process-contributions --dry-run
php artisan vicoba:apply-penalties --dry-run

# Run the task scheduler (for scheduled commands)
php artisan schedule:work
```

### Scheduled tasks (`app/Console/Kernel.php`)

| Command                                   | Schedule               | Purpose                            |
| ----------------------------------------- | ---------------------- | ---------------------------------- |
| `vicoba:remind-meetings`                  | Daily 06:00            | Meeting reminders                  |
| `vicoba:fine-reminders`                   | Daily 09:00            | Fine reminders                     |
| `vicoba:process-contributions`            | Weekly Mon 08:00       | Auto-create recurring contributions |
| `vicoba:contribution-check`               | Weekly Mon 09:00       | Contribution status checks         |
| `vicoba:apply-penalties`                  | Daily 23:00            | Late loan penalties                |
| `vicoba:backup`                           | Weekly Sun 02:00       | Compressed DB backup               |
| `vicoba:cleanup-notifications --days=90`  | Weekly Sun 03:00       | Prune old notifications            |

---

## 🚦 Project Status

✅ **Completed** — developed as an academic Final Year Project with a full implementation, 126 passing tests, and documented deployment paths. Actively maintainable and ready for extension.

### 🔮 Future Improvements

- Mobile application reusing the existing REST API
- Mobile money integration (M-Pesa, Tigo Pesa, etc.)
- SMS notifications (e.g. Africa's Talking)
- True real-time via Laravel Reverb
- Cloud deployment (AWS, DigitalOcean)
- Loan scoring, risk analysis, and AI-based anomaly detection
- Multi-tenancy for independent VICOBA groups

---

## 📷 Screenshots

> Screenshots are not yet included in this repository at the main project root.

To add them, drop images into a `screenshots/` folder and reference them here, e.g.:

```markdown
| Login | Dashboard |
| ----- | --------- |
| ![Login](./screenshots/login.png) | ![Dashboard](./screenshots/dashboard.png) |
```

Suggested captures: landing page, login, chairperson dashboard, contribution form, loan amortization view, report output, and the chat interface.

---

## 🤝 Contributing

Contributions are welcome. Suggested workflow:

1. Fork the repository
2. Create a feature branch (`git checkout -b feat/your-feature`)
3. Make your changes
4. Run the test suite (`php artisan test`)
5. Commit your changes
6. Open a pull request

---

## 📄 License

**MIT** — declared in `composer.json` (inherited from the Laravel skeleton). A dedicated `LICENSE` file is not currently present in the repository; consider adding one before public release.

---

## 👨‍💻 Author

**SkyTech** · `skymakx`

* GitHub: [@skymakx](https://github.com/skymakx)
* Brand identity: **SkyTech**
* Name / professional links: not provided — add them here if desired.

---

> This project demonstrates the practical application of Laravel 10, MySQL, and Tailwind CSS to solve a real community-banking problem — combining role-based access control, financial integrity, automation, and multi-channel communication into one maintainable platform.