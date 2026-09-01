# PROJECT_TECHNICAL_INSPECTION.md

## VICOBA Digital Management System — Complete Technical Inspection

---

## 1. Project Overview

### 1.1 Project Name

VICOBA Digital Management System

### 1.2 Project Objective

To develop a web-based system that digitalizes VICOBA (Village Community Bank) operations with automation, transparency, and accountability for informal savings groups in Tanzania. The system replaces manual record-keeping with a role-based digital platform that automates contributions, loan processing with amortization schedules, financial tracking, audit logging, PDF reporting, dividends, withdrawals, meeting management with agenda/tasks, savings goals, notifications (in-app + email + desktop), and automated schedules for recurring contributions and late penalties.

### 1.3 Project Purpose

VICOBA groups play a major role in supporting low-income communities by enabling savings and lending. However, most groups rely on manual systems prone to errors, fraud, and inefficiency. This system addresses these challenges by introducing a structured digital platform with role-based access control, automated financial tracking, immutable audit trails, loan amortization with late penalty enforcement, multi-channel notifications, and comprehensive reporting. The system is designed for deployment in Tanzania and supports Swahili and English languages.

### 1.4 Technologies

| Technology | Purpose |
|-----------|---------|
| Laravel 10.10 | Backend PHP framework (MVC architecture) |
| PHP ^8.1 | Runtime environment |
| MySQL 8+ / MariaDB 11.8 | Relational database |
| Tailwind CSS 3.4 | Utility-first CSS framework for UI |
| Alpine.js | Lightweight JavaScript interactivity |
| Chart.js 4 | Dashboard charts and visualizations |
| Vite 5 | Frontend asset bundling |
| Laravel Sanctum | Authentication (session-based + API token) |
| DomPDF (barryvdh/laravel-dompdf ^3.1) | PDF report generation |
| Maatwebsite Excel ^3.1 | Excel/CSV export |
| SimpleQRCode ^4.2 | QR code generation for meeting check-in |
| Guzzle ^7.2 | HTTP client for API integrations |
| Laravel Echo | WebSocket client for real-time notifications |
| Pusher | WebSocket server (optional) |
| Docker + Docker Compose | Containerized deployment |

### 1.5 Laravel Version

Laravel 10.10 (confirmed in `composer.json`)

### 1.6 PHP Version

PHP ^8.1 (confirmed in `composer.json`). Uses PHP 8.1+ features including enums, named arguments, match expressions, readonly properties, and first-class callable syntax.

### 1.7 MySQL Version

Target: MySQL 8+ or MariaDB 11.8. Uses enum column types, foreign key constraints, JSON columns, and timestamp columns.

### 1.8 Packages

**Production Dependencies:**
- `laravel/framework ^10.10` — Core framework
- `laravel/sanctum ^3.3` — API token authentication and SPA authentication
- `barryvdh/laravel-dompdf ^3.1` — PDF generation from Blade views
- `maatwebsite/excel ^3.1` — Excel/CSV import and export
- `simplesoftwareio/simple-qrcode ^4.2` — QR code generation for meeting check-in tokens
- `guzzlehttp/guzzle ^7.2` — HTTP client
- `laravel/tinker ^2.8` — REPL for artisan

**Development Dependencies:**
- `phpunit/phpunit ^10.1` — Testing framework
- `fakerphp/faker ^1.9.1` — Test data generation
- `laravel/pint ^1.0` — Code style fixer
- `laravel/sail ^1.18` — Docker development environment
- `mockery/mockery ^1.4.4` — Mocking for tests
- `nunomaduro/collision ^7.0` — Error reporting
- `spatie/laravel-ignition ^2.0` — Debug page

### 1.9 Architecture

**Layered Monolithic Architecture with MVC Enhanced by Service and Repository Patterns.**

The architecture follows a four-layer separation:

1. **Presentation Layer** — Blade templates + Tailwind CSS 3 + Alpine.js + Chart.js. Role-aware dashboards (4 variants), professional landing page with glass-morphism navigation, branded authentication pages, responsive sidebar, notification bell with smart polling.

2. **HTTP Layer** — 32 Controllers handling web routes + API routes. Form Requests for validation. Middleware for role enforcement and membership checks.

3. **Business Logic Layer** — 5 Service classes containing all business rules and orchestration. 5 Repository classes for data access abstraction. Events and Listeners for decoupled side effects (ledger entries, audit logs, notifications).

4. **Data Layer** — 30 Eloquent Models with relationships. 55 database migrations. MySQL with foreign key constraints. Cache layer (Laravel Cache) for dashboard statistics.

**Key Design Principles:**
- Separation of Concerns (Controller → Service → Repository)
- Financial Integrity (all money through immutable ledger with balance snapshots)
- Audit-First (every action logged with before/after state)
- RBAC (role middleware + policies)
- In-App First (notifications always save to DB before external delivery)
- Event-Driven (ContributionCreated, LoanApproved → ledger, audit, notification listeners)

### 1.10 MVC Implementation

**Models (30 total):** User, Group, GroupMember, Role, Contribution, Loan, LoanRepayment, LoanAmortization, LoanGuarantor, Fine, Meeting, Attendance, MeetingAgendaItem, MeetingActionTask, MeetingCheckinToken, TransactionLedger, AuditLog, Notification, NotificationType (Enum), Setting, JoinRequest, WithdrawalRequest, SavingsGoal, SocialFundDisbursement, LipaNambaPayment, ChatMessage, ChatMessageReaction, Conversation, PersonalMessage, UserNotificationPreference.

**Views:** 100+ Blade templates organized across 29 directories (admin/, auth/, chat/, components/, dashboards/, dividends/, emails/, errors/, fines/, ledgers/, lipa-namba/, meetings/, members/, notices/, notifications/, personal-chat/, profile/, repayments/, reports/, savings-goals/, social-fund/, vendor/, withdrawals/). 18 reusable Blade components (data-table, kpi-card, status-badge, progress-bar, skeleton-card, skeleton-table, form-card, form-section, page-header, alert-banner, confirm-dialog, empty-state, error-state, input-field, select-field, searchable-select, money-display, section-block, sidebar-section, activity-feed, member-financial-snapshot).

**Controllers (32 total):** AuthController, ForgotPasswordController, DashboardController, ContributionController, BulkContributionController, LoanController, RepaymentController, FineController, MeetingController, MeetingCheckinController, LedgerController, ReportController, NotificationController, AuditController, UserController, GroupController, MemberController, SettingsController, DividendController, WithdrawalController, WithdrawalRequestController, SocialFundController, SocialFundDisbursementController, NoticeController, SavingsGoalController, LipaNambaController, ChatController, PersonalChatController, RoleManagementController, GroupRuleController, JoinRequestController, AuthController (Api).

### 1.11 Authentication Approach

- **Session-based authentication** using Laravel's built-in session driver for web routes
- **Sanctum token-based authentication** for API routes (`auth:sanctum` middleware)
- **Guard:** `web` guard for session auth, `sanctum` guard for API tokens
- **Login:** Email + password with rate limiting (`throttle:10,1`)
- **Registration:** Self-registration creates a pending member; requires chairperson approval
- **Forgot/Reset Password:** Standard Laravel password reset flow via email tokens
- **Remember Me:** Standard Laravel remember token on users table
- **Password Hashing:** Automatic via Eloquent cast `'password' => 'hashed'`
- **Profile Photo:** Stored in `public/storage/profile-photos/` via `updateProfilePhoto` action
- **Password Change:** Available from profile page, validated against current password

### 1.12 Authorization Approach

- **Role-Based Access Control (RBAC)** with 4 active roles: `chairperson`, `treasurer`, `secretary`, `member`
- **Role Middleware:** Custom `CheckRole` middleware registered as `role` alias; accepts multiple roles separated by comma (e.g., `role:treasurer,chairperson`)
- **Membership Middleware:** Custom `CheckMembership` middleware registered as `membership.active`; redirects pending members to a waiting page
- **Policies:** GroupPolicy (view, create, update, delete, addMember, removeMember), LoanPolicy (viewAny, view, create, update, delete, approve, disburse), WithdrawalRequestPolicy (viewAny, view, approve, reject)
- **Inline Authorization:** Many controllers perform inline role checks (e.g., `$user->hasRole('treasurer')`) for fine-grained control within actions

---

## 2. Folder Structure

### 2.1 Root Directory

```
vikoba/
├── app/                    # Application source code (MVC + Services + Repositories)
├── bootstrap/              # Framework bootstrap files
├── config/                 # Configuration files
├── database/               # Migrations, factories, seeders
├── docker/                 # Docker configuration files
├── docs/                   # Project documentation and reports
├── docs02/                 # Audit prompts
├── finalize/               # (empty) Finalization workspace
├── improments/             # UI/UX improvement specs
├── instructions/           # Report analysis prompts
├── lang/                   # Language files (en, sw)
├── new-docs/               # Dashboard polish specs and test scenarios
├── public/                 # Web root (assets, index.php)
├── resources/              # Views, CSS, JS source
├── routes/                 # Route definitions (web, api, console, channels)
├── storage/                # Logs, cache, sessions, compiled views
├── tests/                  # PHPUnit tests (Unit + Feature)
├── vendor/                 # Composer dependencies
├── version2/               # Version 2 workspace (caelus, raven, smart)
├── Dockerfile              # Multi-stage Docker build
├── docker-compose.yml      # Docker Compose orchestration
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
├── tailwind.config.js      # Tailwind CSS configuration
├── vite.config.js          # Vite build configuration
├── .env                    # Environment configuration
└── .env.example            # Environment template
```

### 2.2 app/ Directory

```
app/
├── Console/Commands/               # 4 Artisan commands
│   ├── BackupDatabaseCommand.php   # Database backup with retention
│   ├── GenerateRecurringContributions.php  # Weekly recurring contributions
│   ├── SendMeetingReminders.php    # Daily meeting reminder emails
│   └── ApplyLatePenalties.php      # Nightly overdue penalty application
├── Enums/
│   └── NotificationType.php        # Notification type enum (info, success, warning, error)
├── Events/
│   ├── ContributionCreated.php     # Fired when contribution is recorded
│   ├── LoanApproved.php            # Fired when loan is approved
│   └── NotificationCreated.php     # Fired when notification is created (broadcast)
├── Exceptions/
│   └── Handler.php                 # Global exception handler
├── Helpers/
│   └── helpers.php                 # Global functions: setting(), format_currency(), defaultGroup(), defaultGroupId()
├── Http/
│   ├── Controllers/                # 32 controllers
│   │   ├── Api/                    # API controllers
│   │   │   └── AuthController.php  # API auth (login, register, logout)
│   │   ├── Auth/                   # Web auth controllers
│   │   │   ├── AuthController.php  # Login, register, logout, password change, profile photo
│   │   │   └── ForgotPasswordController.php  # Password reset flow
│   │   ├── AuditController.php
│   │   ├── BulkContributionController.php
│   │   ├── ChatController.php
│   │   ├── ContributionController.php
│   │   ├── Controller.php
│   │   ├── DashboardController.php
│   │   ├── DividendController.php
│   │   ├── FineController.php
│   │   ├── GroupController.php
│   │   ├── GroupRuleController.php
│   │   ├── JoinRequestController.php
│   │   ├── LedgerController.php
│   │   ├── LipaNambaController.php
│   │   ├── LoanController.php
│   │   ├── MeetingCheckinController.php
│   │   ├── MeetingController.php
│   │   ├── MemberController.php
│   │   ├── NoticeController.php
│   │   ├── NotificationController.php
│   │   ├── PersonalChatController.php
│   │   ├── RepaymentController.php
│   │   ├── ReportController.php
│   │   ├── RoleManagementController.php
│   │   ├── SavingsGoalController.php
│   │   ├── SettingsController.php
│   │   ├── SocialFundController.php
│   │   ├── SocialFundDisbursementController.php
│   │   ├── UserController.php
│   │   ├── WithdrawalController.php
│   │   └── WithdrawalRequestController.php
│   ├── Middleware/                  # 7 custom middleware
│   │   ├── Authenticate.php
│   │   ├── CheckMembership.php     # Redirects pending members
│   │   ├── CheckRole.php           # Role-based access control
│   │   ├── EncryptCookies.php
│   │   ├── PreventRequestsDuringMaintenance.php
│   │   ├── RedirectIfAuthenticated.php
│   │   ├── SetLocaleFromSession.php # Language switching middleware
│   │   ├── TrimStrings.php
│   │   ├── TrustProxies.php
│   │   ├── ValidateSignature.php
│   │   └── VerifyCsrfToken.php
│   ├── Requests/                    # 3 Form Request classes
│   │   ├── StoreContributionRequest.php
│   │   ├── StoreLoanRequest.php
│   │   └── StoreUserRequest.php
│   └── Kernel.php                   # HTTP kernel with middleware registration
├── Listeners/
│   ├── CreateAuditLog.php           # Creates audit log for ContributionCreated, LoanApproved
│   ├── CreateDefaultNotificationPreferences.php  # Creates default prefs on user registration
│   └── CreateLedgerEntry.php        # Creates ledger entry for ContributionCreated, LoanApproved
├── Mail/
│   └── NotificationMail.php         # Queuable mailable with branded HTML template
├── Models/                          # 30 Eloquent models
│   ├── Attendance.php
│   ├── AuditLog.php
│   ├── ChatMessage.php
│   ├── ChatMessageReaction.php
│   ├── Contribution.php
│   ├── Conversation.php
│   ├── Fine.php
│   ├── Group.php
│   ├── GroupMember.php
│   ├── JoinRequest.php
│   ├── LipaNambaPayment.php
│   ├── Loan.php
│   ├── LoanAmortization.php
│   ├── LoanGuarantor.php
│   ├── LoanRepayment.php
│   ├── Meeting.php
│   ├── MeetingActionTask.php
│   ├── MeetingAgendaItem.php
│   ├── MeetingCheckinToken.php
│   ├── Notice.php
│   ├── Notification.php
│   ├── PersonalMessage.php
│   ├── Role.php
│   ├── SavingsGoal.php
│   ├── Setting.php
│   ├── SocialFundDisbursement.php
│   ├── TransactionLedger.php
│   ├── User.php
│   ├── UserNotificationPreference.php
│   └── WithdrawalRequest.php
├── Notifications/
│   └── (Laravel default notification channel infrastructure)
├── Policies/
│   ├── GroupPolicy.php
│   ├── LoanPolicy.php
│   └── WithdrawalRequestPolicy.php
├── Providers/
│   ├── AppServiceProvider.php
│   ├── AuthServiceProvider.php
│   ├── BroadcastServiceProvider.php
│   ├── EventServiceProvider.php     # Event-Listener mapping
│   └── RouteServiceProvider.php
├── Repositories/
│   ├── BaseRepository.php           # Generic CRUD operations
│   ├── ContributionRepository.php
│   ├── LedgerRepository.php         # Group balance calculation, date range queries
│   ├── LoanRepository.php           # Pending approvals, active loans
│   └── UserRepository.php
└── Services/
    ├── AuditService.php             # Immutable audit trail logging
    ├── ContributionService.php      # Contribution recording with events
    ├── LedgerService.php            # Double-entry-inspired financial ledger
    ├── LoanService.php              # Full loan lifecycle management
    └── NotificationService.php      # Multi-channel notification delivery
```

### 2.3 Key Folder Purposes

**Controllers** — Handle HTTP requests, validate input, call services, return views/responses. All 32 controllers follow the same pattern: constructor injection of services, standard CRUD actions, role-based inline checks.

**Models** — 30 Eloquent models representing database tables. Each defines `$fillable`, `$casts`, and relationships (belongsTo, hasMany, belongsToMany). Business logic is kept minimal in models; financial calculations live in services.

**Services** — 5 service classes containing all business logic and orchestration. Controllers delegate to services for all write operations. Services wrap operations in `DB::transaction()` blocks, call audit/notification services, and fire events.

**Repositories** — 5 repository classes abstracting data access. `BaseRepository` provides generic `create()`, `findOrFail()`, `getByGroup()`, `getByUser()`. Specialized repositories add domain-specific queries.

**Middleware** — `CheckRole` validates user has at least one of the required roles. `CheckMembership` redirects pending members to a waiting page. `SetLocaleFromSession` enables English/Swahili language switching.

**Events/Listeners** — Decoupled side effects. `ContributionCreated` triggers `CreateLedgerEntry@handleContribution` and `CreateAuditLog@handleContribution`. `LoanApproved` triggers `CreateLedgerEntry@handleLoan` and `CreateAuditLog@handleLoan`. `NotificationCreated` broadcasts via WebSocket.

**Providers** — `EventServiceProvider` maps events to listeners. `AppServiceProvider` registers bindings. `AuthServiceProvider` registers policies.

**Helpers** — Global functions: `setting($key)` reads from `settings` table, `format_currency($amount)` formats with TSh symbol, `defaultGroup()` returns the first group (cached for 1 hour), `defaultGroupId()` returns its ID.

---

## 3. Routes

### 3.1 Web Routes (routes/web.php — 298 lines)

**Public Routes:**

| Method | URI | Name | Purpose |
|--------|-----|------|---------|
| GET | `/` | — | Landing page (welcome view) |
| GET | `/language/{locale}` | `language.switch` | Toggle language (en/sw) |
| GET | `/meeting-checkin/{token}` | `meetings.qr-checkin` | QR code check-in page (no auth) |

**Guest Routes (middleware: guest):**

| Method | URI | Name | Purpose |
|--------|-----|------|---------|
| GET | `/login` | `login` | Show login form |
| POST | `/login` | — | Process login (throttle:10,1) |
| GET | `/register` | `register` | Show registration form |
| POST | `/register` | — | Process registration |
| GET | `/forgot-password` | `password.request` | Show forgot password form |
| POST | `/forgot-password` | `password.email` | Send reset link email |
| GET | `/reset-password/{token}` | `password.reset` | Show reset password form |
| POST | `/reset-password` | `password.update` | Process password reset |

**Authenticated + Active Membership Routes (middleware: auth, membership.active):**

| Method | URI | Name | Middleware | Purpose |
|--------|-----|------|-----------|---------|
| GET | `/dashboard` | `dashboard` | — | Role-based redirect |
| GET | `/profile` | `profile` | — | Show profile page |
| POST | `/profile/password` | `profile.password` | — | Change password |
| POST | `/profile/photo` | `profile.photo` | — | Upload profile photo |
| GET | `/pending` | `membership.pending` | (no membership check) | Pending membership page |
| POST | `/join-requests/{joinRequest}/payment` | `join-requests.payment` | — | Self-submit payment |

**Admin Routes (prefix: admin, middleware: role:chairperson):**

| Method | URI | Name | Purpose |
|--------|-----|------|---------|
| GET | `/admin/dashboard` | `admin.dashboard` | Chairperson dashboard |
| GET/POST/PUT/DELETE | `/admin/users/*` | `admin.users.*` | User CRUD |
| GET | `/admin/users/export/csv` | `admin.users.export` | Export users CSV |
| GET/POST/PUT/DELETE | `/admin/groups/*` | `admin.groups.*` | Group CRUD |
| POST | `/admin/groups/{group}/members` | `admin.groups.members.add` | Add member to group |
| DELETE | `/admin/groups/{group}/members/{user}` | `admin.groups.members.remove` | Remove member |
| GET/POST/PUT/DELETE | `/admin/roles/*` | `admin.roles.*` | Role management |
| GET/POST | `/admin/settings` | `admin.settings.*` | System settings |
| GET | `/admin/rules/edit` | `admin.groups.rules.edit` | Edit group rules |
| POST | `/admin/rules` | `admin.groups.rules.update` | Update group rules |
| GET | `/admin/rules` | `admin.groups.rules` | View group rules (all roles) |
| GET/POST | `/admin/join-requests/*` | `admin.join-requests.*` | Join request management |

**Secretary Routes (prefix: secretary, middleware: role:secretary,chairperson):**

| Method | URI | Name | Purpose |
|--------|-----|------|---------|
| GET | `/secretary/users/create` | `secretary.users.create` | Create user form |
| POST | `/secretary/users` | `secretary.users.store` | Store new user |

**Role Dashboards:**

| Method | URI | Name | Middleware | Purpose |
|--------|-----|------|-----------|---------|
| GET | `/treasurer/dashboard` | `treasurer.dashboard` | role:treasurer,chairperson | Treasurer dashboard |
| GET | `/chairperson/dashboard` | `chairperson.dashboard` | role:chairperson,chairperson | Chairperson dashboard |
| GET | `/secretary/dashboard` | `secretary.dashboard` | role:secretary,chairperson | Secretary dashboard |
| GET | `/member/dashboard` | `member.dashboard` | role:member | Member dashboard |

**Contribution Routes:**

| Method | URI | Name | Middleware | Purpose |
|--------|-----|------|-----------|---------|
| GET | `/contributions` | `contributions.index` | — | List contributions |
| GET | `/contributions/create` | `contributions.create` | role:treasurer | Create form |
| POST | `/contributions` | `contributions.store` | role:treasurer | Record contribution |
| GET | `/contributions/{contribution}` | `contributions.show` | — | View contribution |
| GET | `/contributions/{contribution}/edit` | `contributions.edit` | role:treasurer | Edit form |
| PUT | `/contributions/{contribution}` | `contributions.update` | role:treasurer | Update contribution |
| DELETE | `/contributions/{contribution}` | `contributions.destroy` | role:treasurer | Delete contribution |
| GET | `/contributions/export/csv` | `contributions.export` | — | Export CSV |
| GET | `/contributions/export/excel` | `contributions.export.excel` | — | Export Excel |
| GET | `/contributions/bulk/create` | `contributions.bulk.create` | role:treasurer | Bulk create form |
| POST | `/contributions/bulk/store` | `contributions.bulk.store` | role:treasurer | Bulk store |

**Loan Routes:**

| Method | URI | Name | Middleware | Purpose |
|--------|-----|------|-----------|---------|
| GET/POST/PUT/DELETE | `/loans/*` | `loans.*` | — | Loan CRUD (resource) |
| GET | `/loans/pending/all` | `loans.pending` | role:chairperson | Pending approvals |
| POST | `/loans/{loan}/approve` | `loans.approve` | role:chairperson | Approve loan |
| POST | `/loans/{loan}/reject` | `loans.reject` | role:chairperson | Reject loan |
| POST | `/loans/{loan}/disburse` | `loans.disburse` | role:treasurer | Disburse loan |
| GET | `/loans/{loan}/repay/create` | `loans.repay.create` | role:treasurer | Repayment form |
| POST | `/loans/{loan}/repay` | `loans.repay` | role:treasurer | Record repayment |
| PATCH | `/loans/{loan}/guarantors/{guarantor}/respond` | `loans.guarantors.respond` | — | Guarantor response |
| GET | `/guarantor-requests` | `guarantor-requests.index` | — | View guarantor requests |
| GET | `/loans/export/csv` | `loans.export` | — | Export CSV |
| GET | `/loans/export/excel` | `loans.export.excel` | — | Export Excel |

**Meeting Routes:**

| Method | URI | Name | Middleware | Purpose |
|--------|-----|------|-----------|---------|
| GET/POST/PUT/DELETE | `/meetings/*` | `meetings.*` | — (except create/edit/store/update/destroy require role:secretary,chairperson) | Meeting CRUD |
| POST | `/meetings/{meeting}/check-in` | `meetings.check-in` | — | QR check-in |
| POST | `/meetings/{meeting}/attendance` | `meetings.attendance` | — | Mark attendance |
| POST | `/meetings/{meeting}/minutes` | `meetings.minutes` | — | Save minutes |
| GET | `/meetings/{meeting}/export-pdf` | `meetings.export-pdf` | role:secretary,chairperson | Export meeting PDF |
| POST | `/meetings/{meeting}/agenda` | `meetings.agenda.add` | — | Add agenda item |
| PUT | `/meetings/agenda/{agendaItem}` | `meetings.agenda.update` | — | Update agenda item |
| DELETE | `/meetings/agenda/{agendaItem}` | `meetings.agenda.remove` | — | Remove agenda item |
| POST | `/meetings/{meeting}/tasks` | `meetings.tasks.add` | — | Add action task |
| PUT | `/meetings/tasks/{task}` | `meetings.tasks.update` | — | Update action task |
| DELETE | `/meetings/tasks/{task}` | `meetings.tasks.remove` | — | Remove action task |

**Other Routes:** Ledger (treasurer only), Audit Logs (chairperson only), Notifications (all roles), Fines (all roles, store/pay treasurer), Members (all roles), Repayments, Social Fund, Social Fund Disbursements (with approval workflow), Reports (12 report types), Dividends (treasurer), Withdrawals (member), Withdrawal Requests (with chairperson approval), Savings Goals, Lipa Namba, Chat, Personal Chat, Notices.

### 3.2 API Routes (routes/api.php — 49 lines)

All API routes are prefixed with `v1` and rate-limited (`throttle:60,1`).

| Method | URI | Middleware | Purpose |
|--------|-----|-----------|---------|
| POST | `/v1/auth/login` | throttle:5,1 | API login (returns Sanctum token) |
| POST | `/v1/auth/register` | throttle:3,60 | API registration |
| POST | `/v1/auth/logout` | auth:sanctum | Revoke token |
| GET | `/v1/users` | auth:sanctum | Paginated user list |
| GET | `/v1/users/{user}` | auth:sanctum | Single user with relationships |
| GET | `/v1/groups` | auth:sanctum | Paginated group list |
| GET | `/v1/groups/{group}` | auth:sanctum | Single group with members |
| GET | `/v1/contributions` | auth:sanctum | Paginated contributions |
| GET | `/v1/contributions/{contribution}` | auth:sanctum | Single contribution |
| GET | `/v1/loans` | auth:sanctum | Paginated loans |
| GET | `/v1/loans/{loan}` | auth:sanctum | Single loan with repayments |
| GET | `/v1/ledger` | auth:sanctum | Paginated ledger entries |
| GET | `/v1/audit-logs` | auth:sanctum | Paginated audit logs |
| GET | `/v1/notifications` | auth:sanctum | Paginated notifications |

All API responses use `ApiResponse::paginated()` or `ApiResponse::success()` helper, wrapped in JSON Resources (UserResource, GroupResource, ContributionResource, LoanResource, LedgerResource, AuditLogResource).

---

## 4. Controllers

### 4.1 AuthController (Auth/)

**Responsibilities:** Login form display, login processing (rate limited), registration form display, registration processing, logout, password change, profile photo upload.

**Methods:**
- `showLoginForm()` — Returns `auth.login` view
- `login(Request)` — Validates email+password, attempts auth, redirects by role
- `showRegisterForm()` — Returns `auth.register` view
- `register(Request)` — Creates user with hashed password, assigns 'member' role, creates JoinRequest and GroupMember (pending status)
- `logout(Request)` — Invalidates session, regenerates token, redirects to login
- `changePassword(Request)` — Validates current_password + password + password_confirmation, updates password
- `updateProfilePhoto(Request)` — Validates image file, stores in `public/profile-photos/`, updates user profile_photo field

**Validation:** Login uses Laravel's `Auth::attempt()`. Registration validates name (required|string|max:255), email (required|email|unique:users), phone (nullable|string|max:20), password (required|string|min:8|confirmed). Password change validates current_password matches, new password meets requirements.

### 4.2 DashboardController

**Responsibilities:** Role-based dashboard rendering. Four distinct dashboards with role-specific KPIs, charts, activity feeds, and personal statistics.

**Methods:**
- `redirect()` — Inspects user roles and redirects to the appropriate role dashboard
- `treasurer()` — Returns `dashboards.treasurer` view with: group balance, total contributions, social fund, outstanding loans, active loan count, pending fines, members in arrears, weekly collections, active members, repayments due, recent transactions, chart data, outstanding obligations, today's tasks, group activity, personal stats
- `chairperson()` — Returns `dashboards.chairperson` view with: group savings, social fund, active loans, outstanding balance, pending approvals, overdue items, active members, this week's contributions, this month's repayments, pending loan approvals, overdue obligations, recent business activity, pending join requests
- `secretary()` — Returns `dashboards.secretary` view with: upcoming meetings, meetings held, total members, attendance rate, last meeting stats, pending member actions, recent admin activity
- `member()` — Returns `dashboards.member` view with: total saved, social fund total, active loan balance, repayments made, amount due, pending fines, contributions this week, savings chart, personal activity, financial status, next meeting, guarantor requests, loan progress

**Dependencies:** LedgerRepository, NotificationService. Uses `Cache::remember()` with 60-120 second TTL for performance.

**Business Logic:** The `getGroupActivity()` method aggregates recent contributions, loans, repayments, fines, and meetings into a unified activity feed. The `getPersonalMemberStats()` method calculates individual member statistics across all financial dimensions.

### 4.3 ContributionController

**Responsibilities:** Full CRUD for contributions. Filters, search, pagination, summary statistics, CSV/Excel export.

**Methods:**
- `index(Request)` — Lists contributions with filters (search by member name, type, status, date range). Treasurers see all group contributions; members see only their own. Calculates weekly/monthly summary stats.
- `create(Request)` — Returns create form with group members list for selection
- `store(StoreContributionRequest)` — Delegates to ContributionService::recordContribution()
- `show(Contribution)` — Shows single contribution with user and group loaded
- `edit(Contribution)` — Returns edit form
- `update(Request, Contribution)` — Validates amount, type, notes; updates; logs audit; sends notifications
- `destroy(Contribution)` — Reverses ledger entry; logs audit; deletes; sends notifications
- `exportCsv(Request)` — Generates CSV download
- `exportExcel(Request)` — Generates Excel download via Maatwebsite/Excel

**Authorization:** Members can only view/edit their own contributions. Treasurers can manage all contributions. Create, update, destroy are restricted to treasurer role via middleware.

### 4.4 LoanController

**Responsibilities:** Complete loan lifecycle management — application, approval, rejection, disbursement, repayment, guarantor management, export.

**Methods:**
- `index(Request)` — Lists loans with filters (search, status). Treasurers see all; members see own. KPIs: active count, pending count, outstanding amount, overdue count.
- `create()` — Returns loan application form. Checks eligibility (4 weeks active membership), max loan amount (based on contributions minus active loans), existing active loan status, available guarantors.
- `store(StoreLoanRequest)` — Delegates to LoanService::applyForLoan(). Creates guarantor records and sends notifications to guarantors, chairperson, and treasurer.
- `show(Loan)` — Shows loan with user, group, repayments, approvedBy, disbursedBy, schedules, guarantors
- `edit(Loan)` — Returns edit form with max amount and available guarantors
- `update(Request, Loan)` — Validates amount, purpose; updates; logs audit; notifies
- `destroy(Loan)` — Reverses ledger entry; logs audit; deletes; notifies
- `approve(Request, Loan)` — Delegates to LoanService::approveLoan()
- `reject(Request, Loan)` — Delegates to LoanService::rejectLoan()
- `disburse(Request, Loan)` — Delegates to LoanService::disburseLoan() (treasurer/chairperson only)
- `repay(Request, Loan)` — Validates amount against remaining balance; delegates to LoanService::processRepayment()
- `createRepayment(Loan)` — Returns repayment form with remaining amount calculated
- `respondGuarantor(Request, Loan, LoanGuarantor)` — Updates guarantor status; notifies borrower and chairperson
- `guarantorRequests()` — Lists pending and past guarantor requests for current user
- `pending()` — Lists all pending loans for chairperson review
- `exportCsv(Request)` / `exportExcel(Request)` — Export functions

**Loan Lifecycle:** pending → approved → active → completed. Guarantors must all approve before chairperson can approve. Disbursement requires treasurer role. Repayments are recorded by treasurer/chairperson.

### 4.5 MeetingController

**Responsibilities:** Meeting CRUD, attendance tracking (manual + QR check-in), minutes, agenda items, action tasks, PDF export.

**Methods:**
- `index()` — Lists meetings with stats (upcoming, held this month, average attendance rate, missed attendance)
- `create()` / `store(Request)` — Create meeting with optional agenda items
- `edit(Meeting)` / `update(Request, Meeting)` — Update meeting details, status changes trigger notifications
- `destroy(Meeting)` — Delete meeting with notifications
- `show(Meeting)` — Shows meeting with attendance, agenda items, action tasks, QR code
- `checkIn(Meeting)` — Member self-check-in (validates active membership, creates/updates attendance)
- `markAttendance(Request, Meeting)` — Bulk attendance marking (present/absent/excused)
- `saveMinutes(Request, Meeting)` — Save meeting minutes, optionally mark as completed
- `exportPdf(Meeting)` — Download meeting minutes as PDF
- `addAgendaItem(Request, Meeting)` — Add agenda item with auto-incrementing order
- `updateAgendaItem(Request, MeetingAgendaItem)` — Update agenda item (title, description, duration, status)
- `removeAgendaItem(MeetingAgendaItem)` — Delete agenda item
- `addActionTask(Request, Meeting)` — Create action task with assignee
- `updateActionTask(Request, MeetingActionTask)` — Update task status (pending/in_progress/completed/cancelled)
- `removeActionTask(MeetingActionTask)` — Delete task

**QR Check-in Flow:** Meeting creates a `MeetingCheckinToken` with a UUID. QR code is generated using SimpleQRCode. Members scan QR code which navigates to `/meeting-checkin/{token}`. The `MeetingCheckinController::show()` renders the check-in page. On click, `checkIn()` validates membership and creates/updates attendance record.

**Dependencies:** AuditService, NotificationService, SimpleSoftwareIO\QrCode\Facades\QrCode, Barryvdh\DomPDF\Facade\Pdf.

### 4.6 ReportController

**Responsibilities:** 12 different report types with PDF, CSV, and HTML rendering.

**Reports Available:**

| Report | Format | Description |
|--------|--------|-------------|
| Group Statement | PDF, CSV, HTML | All ledger transactions with date range filter, totals (IN/OUT), balance |
| Member Statement | PDF, CSV | Individual member's contributions, loans, total saved, active loans |
| Loan Report | PDF, CSV, HTML | All loans with amounts, repayments, outstanding |
| Overdue Repayments | HTML, CSV | Loans with overdue amortization schedules |
| Fines Report | HTML, CSV | All fines with status filter, pending/paid totals |
| Attendance Report | HTML, CSV | Per-member attendance statistics (present/late/absent) |
| Loan Aging | HTML, CSV | Loans categorized by overdue days (current, 30, 60, 90+) |
| Profit & Loss | HTML | Income vs expenses with date range |
| Financial Statement | HTML | Total savings, social fund, fines, penalties, outstanding loans, assets |
| Member Passbook | HTML | Individual member's complete financial history |

**PDF Generation:** Uses `Barryvdh\DomPDF\Facade\Pdf::loadView()` with Blade templates in `resources/views/reports/`. PDFs are styled with inline CSS for professional formatting.

### 4.7 NotificationController

**Responsibilities:** Notification listing, mark read, mark all read, delete, unread count (AJAX), dropdown (AJAX), preference management.

**Methods:**
- `index()` — Lists all notifications for current user
- `markAsRead(Notification)` — Marks single notification as read (supports JSON response for AJAX)
- `markAllAsRead()` — Marks all unread notifications as read
- `destroy(Notification)` — Deletes notification
- `unreadCount()` — Returns JSON with count and latest notification title/type
- `dropdown()` — Returns JSON with last 8 notifications for navbar dropdown
- `updatePreferences(Request)` — Updates notification preferences (in_app, email toggles)

**AJAX Support:** `unreadCount()` and `dropdown()` return JSON responses for the notification bell polling (every 10 seconds via JavaScript).

### 4.8 DividendController

**Responsibilities:** Dividend calculation and distribution.

**Methods:**
- `index()` — Shows dividend dashboard: available for distribution (30% of group balance), total distributed, pending, last distribution date, per-member history
- `calculate()` — Calculates dividend preview: each member's share percentage based on their contributions relative to total contributions, applied to 30% of group balance
- `distribute()` — Executes distribution within DB transaction: creates ledger entries for each member, sends individual notifications, logs audit

**Business Rule:** Dividend = (member's total contributions / group's total contributions) × (30% × group balance). Only treasurers can access this module.

### 4.9 WithdrawalController

**Responsibilities:** Self-service member withdrawal with net payout calculation.

**Methods:**
- `index()` — Shows withdrawal history, net available (savings - outstanding loans - unpaid fines - social fund)
- `process(Request)` — Calculates net payable (savings - loans - unpaid fines - social fund), records ledger entry, updates membership to inactive, logs audit, notifies chairperson and group

**Business Rule:** Net payable = Total savings - Outstanding loans - Unpaid fines - Social fund contributions. If negative, withdrawal is blocked. Membership status is set to 'inactive' after withdrawal.

### 4.10 Other Controllers

**BulkContributionController** — Bulk contribution entry for treasurer: select multiple members, enter amounts, store all at once.

**ChatController** — Group chat with message sending, file attachments (images + documents up to 5MB), typing indicators (Cache-based), message reactions (emoji toggle), reply-to support, real-time fetch via polling.

**PersonalChatController** — 1-on-1 messaging between group members with conversation management, member search, message history.

**FineController** — Fine management: create fines (late_contribution, missed_meeting, late_loan), mark as paid, Excel export. Ledger entry recorded on creation.

**JoinRequestController** — Membership request workflow: member registers → creates JoinRequest with 'pending' status → chairperson approves/rejects → membership activated. Payment confirmation via Lipa Namba. Self-submitted payment support.

**LipaNambaController** — Payment reference management for mobile money (Lipa Namba is Tanzanian mobile payment reference system).

**SavingsGoalController** — Personal savings goal tracking: create, update, delete goals with target amounts and deadlines. Progress bars calculated from contributions.

**SocialFundController** — Social fund contribution tracking and CSV export.

**SocialFundDisbursementController** — Social fund disbursement workflow: request → chairperson approve → treasurer disburse. Balance validation (cannot exceed collected social fund minus already disbursed).

**WithdrawalRequestController** — Formal withdrawal request workflow: member submits request → chairperson approves/rejects.

**GroupRuleController** — Group rules management (viewable by all, editable by chairperson only).

**RoleManagementController** — Role CRUD (create, edit, delete roles — view disabled).

**UserController** — User CRUD, CSV export, role/group assignment.

**GroupController** — Group CRUD, member management (add/remove), member transfer.

**MemberController** — Member listing, profile views, statement generation, passbook PDF export.

**SettingsController** — System settings management (DB-driven key-value store).

**LedgerController** — Financial ledger viewing and CSV export (treasurer only).

**AuditController** — Audit log viewing, detail view, CSV export (chairperson only).

**MeetingCheckinController** — QR code check-in page rendering (public, no auth required).

---

## 5. Models

### 5.1 User Model

**Table:** `users`
**Traits:** HasApiTokens, HasFactory, Notifiable

**Fillable:** name, email, password, phone, sex, location, profile_photo, is_active
**Hidden:** password, remember_token
**Casts:** email_verified_at (datetime), password (hashed), is_active (boolean)

**Relationships:**
- `roles()` — belongsToMany(Role) with timestamps
- `groups()` — belongsToMany(Group) through group_members pivot (with status, role_id, joined_at)
- `groupMembers()` — hasMany(GroupMember)
- `contributions()` — hasMany(Contribution)
- `loans()` — hasMany(Loan)
- `guaranteedLoans()` — hasMany(LoanGuarantor) with loan eager loaded
- `transactions()` — hasMany(TransactionLedger)
- `fines()` — hasMany(Fine)
- `vicobaNotifications()` — hasMany(Notification)
- `auditLogs()` — hasMany(AuditLog)
- `notificationPreferences()` — hasMany(UserNotificationPreference)
- `createdMeetings()` — hasMany(Meeting, 'created_by')
- `attendances()` — hasMany(Attendance)

**Accessors:**
- `getProfilePhotoUrlAttribute()` — Returns asset URL for profile photo or empty string
- `getInitialAttribute()` — Returns first character of name (uppercase)

**Business Methods:**
- `hasRole(string $role)` — Checks if user has specified role
- `getMaxLoanAmount(int $groupId)` — Calculates maximum loan amount: `total confirmed weekly contributions - active/approved loan principal`

### 5.2 Group Model

**Table:** `groups`
**Fillable:** name, description, contribution_minimum, social_fund_amount, registration_fee, max_members, rules, interest_rate, start_date, status

**Casts:** contribution_minimum (decimal:2), social_fund_amount (decimal:2), registration_fee (decimal:2), interest_rate (decimal:2), start_date (date), max_members (integer)

**Relationships:**
- `users()` — belongsToMany(User) through group_members pivot
- `groupMembers()` / `members()` — hasMany(GroupMember)
- `contributions()` — hasMany(Contribution)
- `loans()` — hasMany(Loan)
- `transactions()` — hasMany(TransactionLedger)
- `fines()` — hasMany(Fine)
- `meetings()` — hasMany(Meeting)

### 5.3 Contribution Model

**Table:** `contributions`
**Fillable:** group_id, user_id, amount, type, status, transaction_date, notes
**Casts:** amount (decimal:2), transaction_date (date)
**Type Enum:** weekly, social_fund, penalty
**Status Enum:** pending, confirmed, partial

**Relationships:**
- `group()` — belongsTo(Group)
- `user()` — belongsTo(User)

### 5.4 Loan Model

**Table:** `loans`
**Fillable:** group_id, user_id, amount, interest_rate, total_payable, duration_weeks, purpose, status, approved_by, approved_at, disbursed_by, disbursed_at, notes

**Casts:** amount (decimal:2), interest_rate (decimal:2), total_payable (decimal:2), duration_weeks (integer), approved_at (datetime), disbursed_at (datetime)
**Status Enum:** pending, approved, rejected, active, completed

**Relationships:**
- `group()` — belongsTo(Group)
- `user()` — belongsTo(User)
- `approvedBy()` — belongsTo(User, 'approved_by')
- `disbursedBy()` — belongsTo(User, 'disbursed_by')
- `repayments()` — hasMany(LoanRepayment)
- `schedules()` — hasMany(LoanAmortization) ordered by installment_number
- `guarantors()` — hasMany(LoanGuarantor) with user eager loaded

### 5.5 LoanAmortization Model

**Table:** `loan_amortizations`
**Fillable:** loan_id, installment_number, amount, principal, interest, paid_amount, due_date, status

**Status Enum:** pending, partial, paid, late

### 5.6 TransactionLedger Model

**Table:** `transactions_ledger`
**Fillable:** group_id, user_id, type, direction, amount, balance_before, balance_after, reference_type, reference_id, description

**Casts:** amount (decimal:2), balance_before (decimal:2), balance_after (decimal:2)
**Direction Enum:** IN, OUT

### 5.7 Other Models

**Fine** — Table: fines. Types: late_contribution, missed_meeting, late_loan. Status: pending, paid, waived. Relationships: group, user.

**Meeting** — Table: meetings. Status: scheduled, completed, cancelled. Relationships: group, createdBy, attendances, agendaItems, actionTasks.

**Attendance** — Table: attendance. Status: present, absent, late, excused. Scopes: present(). Relationships: meeting, user.

**Notification** — Table: notifications. Status: unread, read. Types: info, success, warning, error. Relationships: user.

**AuditLog** — Table: audit_logs. Stores user_id, action_type, model_type, model_id, description, old_values (JSON), new_values (JSON), ip_address, user_agent.

**GroupMember** — Table: group_members. Status: active, pending, inactive. Pivot table with user_id, group_id, status, role_id, joined_at, activated_at.

**Role** — Table: roles. Has name, description. BelongsToMany users.

**Setting** — Table: settings. Key-value store with `get($key, $default)` static method.

**JoinRequest** — Table: join_requests. Status: pending, completed, rejected, approved. Relationships: user, group, payment, approvedBy, rejectedBy.

**WithdrawalRequest** — Table: withdrawal_requests. Status: pending, approved, rejected. Relationships: user, group, approvedBy, rejectedBy.

**SavingsGoal** — Table: savings_goals. Relationships: user. Fields: target_amount, current_amount, deadline, status.

**SocialFundDisbursement** — Table: social_fund_disbursements. Status: pending, approved, disbursed, rejected. Relationships: user, group, approvedBy, disbursedBy, rejectedBy.

**LipaNambaPayment** — Table: lipa_namba_payments. Relationships: user, group.

**ChatMessage** — Table: chat_messages. Relationships: user, group, replyTo (self), reactions. Fields: message, attachment_path, attachment_type, attachment_name.

**ChatMessageReaction** — Table: chat_message_reactions. Relationships: chatMessage, user.

**Conversation** / **PersonalMessage** — 1-on-1 chat models.

**MeetingAgendaItem** / **MeetingActionTask** — Meeting sub-item models with ordering and status tracking.

**MeetingCheckinToken** — Token model for QR check-in. Fields: meeting_id, token (UUID), expires_at, used. Static `generateFor($meeting)` factory method.

**LoanGuarantor** — Guarantor model with loan_id, user_id, guaranteed_amount, status (pending/approved/rejected), responded_at.

**UserNotificationPreference** — Per-user, per-category notification preferences (in_app, email booleans). Static `wantsInApp()` and `wantsEmail()` methods.

---

## 6. Database

### 6.1 Migration Summary

55 migration files creating the complete database schema. Core tables are created in the initial migration batch (2026_07_01_*), with subsequent batches adding features (enum fixes, indexes, new tables, column additions).

### 6.2 Table Details

**users**
| Column | Type | Constraints | Purpose |
|--------|------|-------------|---------|
| id | bigint | PK, auto-increment | Unique user identifier |
| name | varchar(255) | NOT NULL | Full name |
| email | varchar(255) | UNIQUE, NOT NULL | Email address |
| phone | varchar(20) | NULLABLE | Phone number |
| email_verified_at | timestamp | NULLABLE | Email verification timestamp |
| password | varchar(255) | NOT NULL | Hashed password |
| is_active | boolean | DEFAULT true | Account active status |
| profile_photo | varchar | NULLABLE | Profile photo path |
| sex | varchar | NULLABLE | Gender |
| location | varchar | NULLABLE | Location/address |
| remember_token | varchar(100) | NULLABLE | Remember me token |
| created_at | timestamp | — | Creation timestamp |
| updated_at | timestamp | — | Last update timestamp |

**groups**
| Column | Type | Constraints | Purpose |
|--------|------|-------------|---------|
| id | bigint | PK | Group identifier |
| name | varchar(255) | NOT NULL | Group name |
| description | text | NULLABLE | Group description |
| contribution_minimum | decimal(12,2) | DEFAULT 10000 | Minimum contribution amount (TSh) |
| social_fund_amount | decimal(12,2) | DEFAULT 2000 | Social fund amount (TSh) |
| interest_rate | decimal(5,2) | DEFAULT 10 | Loan interest rate (%) |
| registration_fee | decimal(12,2) | — | New member registration fee |
| max_members | integer | — | Maximum member capacity |
| rules | text | NULLABLE | Group rules text |
| start_date | date | NULLABLE | Group start date |
| status | enum('active','inactive') | DEFAULT 'active' | Group status |
| created_at / updated_at | timestamps | — | Timestamps |

**roles**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| name | varchar | Role name (chairperson, treasurer, secretary, member) |
| description | varchar | Role description |
| created_at / updated_at | timestamps | — |

**role_user** (pivot)
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| role_id | bigint FK | References roles.id |
| user_id | bigint FK | References users.id |
| created_at / updated_at | timestamps | — |

**group_members**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id (cascade delete) |
| user_id | bigint FK | References users.id (cascade delete) |
| status | enum | active, pending, inactive |
| role_id | bigint FK | References roles.id (set null on delete) |
| joined_at | timestamp | When member joined |
| activated_at | timestamp | When membership was activated |
| created_at / updated_at | timestamps | — |

**contributions**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id (cascade) |
| user_id | bigint FK | References users.id (cascade) |
| amount | decimal(12,2) | Contribution amount (TSh) |
| type | enum | weekly, social_fund, penalty |
| status | enum | pending, confirmed, partial |
| transaction_date | date | Date of transaction |
| notes | text | Optional notes |
| created_at / updated_at | timestamps | — |

**loans**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id (cascade) |
| user_id | bigint FK | References users.id (cascade) |
| amount | decimal(12,2) | Loan principal amount |
| interest_rate | decimal(5,2) | Interest rate percentage |
| total_payable | decimal(12,2) | Total amount to repay (principal + interest) |
| duration_weeks | integer | Loan duration in weeks |
| purpose | varchar | Loan purpose |
| status | enum | pending, approved, rejected, active, completed |
| approved_by | bigint FK | References users.id (set null) |
| approved_at | timestamp | Approval timestamp |
| disbursed_by | bigint FK | References users.id |
| disbursed_at | timestamp | Disbursement timestamp |
| notes | text | Approval/rejection notes |
| created_at / updated_at | timestamps | — |

**loan_repayments**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| loan_id | bigint FK | References loans.id (cascade) |
| amount | decimal(12,2) | Repayment amount |
| payment_date | date | Payment date |
| notes | text | Optional notes |
| recorded_by | bigint FK | References users.id |
| created_at / updated_at | timestamps | — |

**loan_amortizations**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| loan_id | bigint FK | References loans.id (cascade) |
| installment_number | integer | Installment sequence number |
| amount | decimal(12,2) | Total installment amount |
| principal | decimal(12,2) | Principal portion |
| interest | decimal(12,2) | Interest portion |
| paid_amount | decimal(12,2) | Amount paid for this installment |
| due_date | date | Due date |
| status | enum | pending, partial, paid, late |
| created_at / updated_at | timestamps | — |

**loan_guarantors**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| loan_id | bigint FK | References loans.id (cascade) |
| user_id | bigint FK | References users.id |
| guaranteed_amount | decimal(12,2) | Amount guaranteed |
| status | enum | pending, approved, rejected |
| responded_at | timestamp | When guarantor responded |
| created_at / updated_at | timestamps | — |

**fines**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id (cascade) |
| user_id | bigint FK | References users.id (cascade) |
| type | enum | late_contribution, missed_meeting, late_loan |
| amount | decimal(12,2) | Fine amount |
| status | enum | pending, paid, waived |
| reason | text | Optional reason |
| paid_at | timestamp | Payment timestamp |
| created_at / updated_at | timestamps | — |

**meetings**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id |
| title | varchar(255) | Meeting title |
| meeting_date | datetime | Scheduled date/time |
| location | varchar | Meeting location |
| created_by | bigint FK | References users.id |
| notes | text | Optional notes |
| minutes | text | Meeting minutes text |
| status | enum | scheduled, completed, cancelled |
| created_at / updated_at | timestamps | — |

**attendance**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| meeting_id | bigint FK | References meetings.id |
| user_id | bigint FK | References users.id |
| status | enum | present, absent, late, excused |
| checked_in_at | timestamp | QR check-in timestamp |
| created_at / updated_at | timestamps | — |

**transactions_ledger**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| group_id | bigint FK | References groups.id (cascade) |
| user_id | bigint FK | References users.id (set null) |
| type | varchar(50) | Transaction type (contribution, loan_disbursement, loan_repayment, fine, withdrawal, dividend, etc.) |
| direction | enum | IN, OUT |
| amount | decimal(12,2) | Transaction amount |
| balance_before | decimal(12,2) | Group balance before transaction |
| balance_after | decimal(12,2) | Group balance after transaction |
| reference_type | varchar | Polymorphic reference model name |
| reference_id | bigint | Polymorphic reference ID |
| description | text | Transaction description |
| created_at / updated_at | timestamps | — |

**audit_logs**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| user_id | bigint FK | References users.id (set null) |
| action_type | varchar(50) | Action (CREATE, UPDATE, DELETE, APPROVE, REJECT, DISBURSE) |
| model_type | varchar | Affected model class name |
| model_id | bigint | Affected model ID |
| description | text | Human-readable description |
| old_values | json | Previous state snapshot |
| new_values | json | New state snapshot |
| ip_address | varchar(45) | Client IP address |
| user_agent | text | Browser user agent |
| created_at / updated_at | timestamps | — |

**notifications**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| user_id | bigint FK | References users.id |
| type | varchar | info, success, warning, error |
| title | varchar | Notification title |
| message | text | Notification body |
| status | varchar | unread, read |
| read_at | timestamp | When marked as read |
| reference_type | varchar | Polymorphic reference type |
| reference_id | bigint | Polymorphic reference ID |
| created_at / updated_at | timestamps | — |

**settings**
| Column | Type | Purpose |
|--------|------|---------|
| id | bigint | PK |
| key | varchar | Setting key (unique) |
| value | text | Setting value |
| created_at / updated_at | timestamps | — |

**Other tables:** join_requests, withdrawal_requests, savings_goals, social_fund_disbursements, lipa_namba_payments, chat_messages, chat_message_reactions, conversations, personal_messages, meeting_agenda_items, meeting_action_tasks, meeting_checkin_tokens, user_notification_preferences, password_reset_tokens, failed_jobs, personal_access_tokens, jobs.

### 6.3 Indexes

Performance indexes added via migration `2026_07_03_000004_add_audit_ledger_indexes`:
- `audit_logs`: index on user_id, action_type, model_type, model_id
- `transactions_ledger`: index on group_id, user_id, type, reference_type+reference_id

Additional implicit indexes from foreign key constraints on all `*_id` columns.

---

## 7. Authentication

### 7.1 Login Flow

1. User navigates to `/login` (GET) → `AuthController::showLoginForm()` returns `auth.login` view
2. User submits email + password (POST `/login`) → rate limited to 10 attempts per minute
3. `AuthController::login()` validates input, calls `Auth::attempt(['email' => ..., 'password' => ...])`
4. On success: session is created, user is authenticated
5. Controller inspects user roles and redirects: chairperson → `/chairperson/dashboard`, treasurer → `/treasurer/dashboard`, secretary → `/secretary/dashboard`, member → `/member/dashboard`
6. `CheckMembership` middleware checks if user's membership is 'pending' → redirects to `/pending` page if so

### 7.2 Logout Flow

1. User clicks logout → POST `/logout` with CSRF token
2. `AuthController::logout()` invalidates current session, regenerates CSRF token
3. Redirects to login page

### 7.3 Registration Flow

1. Guest visits `/register` → `AuthController::showRegisterForm()` returns `auth.register` view
2. User submits name, email, phone, password, password_confirmation
3. `AuthController::register()` creates User with hashed password (via Eloquent cast)
4. Assigns 'member' role via `Role::where('name', 'member')->first()->users()->attach($user)`
5. Creates `JoinRequest` with status 'pending' for the default group
6. Creates `GroupMember` record with status 'pending'
7. Fires `Registered` event → triggers `SendEmailVerificationNotification` and `CreateDefaultNotificationPreferences` listeners
8. User is logged in and redirected to pending membership page

### 7.4 Forgot Password Flow

1. Guest visits `/forgot-password` → shows form
2. Submits email → `ForgotPasswordController::sendResetLink()` uses `Password::broker()->sendResetLink()`
3. Email sent with reset link containing token from `password_reset_tokens` table
4. User clicks link → `/reset-password/{token}` shows reset form
5. Submits new password → `ForgotPasswordController::reset()` validates token, updates password

### 7.5 Remember Me

Standard Laravel remember me functionality via `remember_token` column on users table and `$remember` parameter in `Auth::attempt()`.

### 7.6 Password Hashing

Automatic via Eloquent cast: `'password' => 'hashed'`. All passwords are hashed using bcrypt before storage. No plaintext passwords are ever stored.

### 7.7 Session Management

- Web routes use session-based authentication (default `web` guard)
- Sessions stored in configured driver (database/files/redis per `.env`)
- `StartSession` middleware in `web` middleware group
- `AuthenticateSession` available but not enabled by default

### 7.8 Guards

- `web` guard — Default for all web routes, uses session driver
- `sanctum` guard — Used for API routes (`auth:sanctum`), uses token driver
- No custom guards defined

---

## 8. Authorization

### 8.1 Role System

Four active roles defined in the system:

| Role | Capabilities |
|------|-------------|
| **chairperson** | Full admin access. Approve/reject loans. Manage users, groups, roles, settings. View audit logs. Approve join requests. Approve/reject social fund disbursements. Approve/reject withdrawal requests. View all dashboards. |
| **treasurer** | Financial operations. Record contributions (individual + bulk). Disburse loans. Record repayments. Manage fines (create, mark paid). View ledger. Export all financial data. Dividend calculation and distribution. View financial reports. |
| **secretary** | Meeting management. Create/edit meetings. Record attendance. Save meeting minutes. Create users (via secretary prefix). Export meeting PDFs. View attendance reports. |
| **member** | Basic member access. View own contributions, loans, fines. Self-service withdrawal. Create guarantor responses. Participate in chat. View notices. Set savings goals. View personal dashboard. |

### 8.2 Middleware Enforcement

**CheckRole middleware** (`role` alias):
- Registered in `Kernel::$middlewareAliases` as `'role' => CheckRole::class`
- Accepts variadic role names: `middleware('role:treasurer')` or `middleware('role:treasurer,chairperson')`
- Checks `$request->user()->roles()->whereIn('name', $roles)->exists()`
- Returns 403 with message "Unauthorized. Required role: ..." if check fails

**CheckMembership middleware** (`membership.active` alias):
- Registered as `'membership.active' => CheckMembership::class`
- Checks user's GroupMember status for the default group
- If status is 'pending', redirects to `/membership.pending` route
- Allows access to `membership.pending`, `logout`, and `language.switch` routes regardless of status
- If no membership record exists, allows normal access (handles users without group assignment)

### 8.3 Policies

**GroupPolicy:**
- `view(User, Group)` — All authenticated users
- `create(User)` — Chairperson only
- `update(User, Group)` — Chairperson only
- `delete(User, Group)` — Chairperson only
- `addMember(User, Group)` — Chairperson only
- `removeMember(User, Group)` — Chairperson only

**LoanPolicy:**
- `viewAny(User)` — All authenticated users
- `view(User, Loan)` — All authenticated users (transparency)
- `create(User)` — All active members (subject to eligibility checks)
- `update(User, Loan)` — Loan owner or chairperson
- `delete(User, Loan)` — Chairperson only
- `approve(User, Loan)` — Chairperson only
- `disburse(User, Loan)` — Treasurer or chairperson

**WithdrawalRequestPolicy:**
- `viewAny(User)` — Chairperson
- `view(User, WithdrawalRequest)` — Chairperson
- `approve(User, WithdrawalRequest)` — Chairperson
- `reject(User, WithdrawalRequest)` — Chairperson

### 8.4 Inline Authorization

Many controllers perform additional inline role checks beyond middleware:
- `LoanController::disburse()` — Checks `$user->hasRole('treasurer') || $user->hasRole('chairperson')`
- `LoanController::repay()` — Same check
- `ContributionController::authorizeContribution()` — Members can only access their own contributions
- `NotificationController::markAsRead()` — Ownership check: `$notification->user_id !== Auth::id()`
- `LoanController::respondGuarantor()` — Ownership check: guarantor must belong to current user

### 8.5 Access Restriction Summary

| Action | Roles Allowed |
|--------|---------------|
| Record contributions | treasurer |
| Disburse loans | treasurer, chairperson |
| Record repayments | treasurer, chairperson |
| Approve/reject loans | chairperson |
| Create fines | treasurer |
| Mark fines paid | treasurer |
| View audit logs | chairperson |
| Manage users/groups/roles/settings | chairperson |
| Create meetings | secretary, chairperson |
| Record attendance | secretary, chairperson |
| Export meeting PDF | secretary, chairperson |
| Calculate/distribute dividends | treasurer |
| View ledger | treasurer |
| View all reports | treasurer, chairperson, secretary |
| Join request management | chairperson |
| Withdrawal request approval | chairperson |
| Social fund disbursement approve/disburse | chairperson/treasurer respectively |

---

## 9. Modules

### 9.1 Members Module

**Purpose:** Manage group members — listing, profiles, statements, passbooks, transfers.

**Workflow:**
1. New users register and become pending members
2. Chairperson approves join request → membership becomes active
3. Active members can participate in all group activities
4. Members can view their profiles, statements, and passbooks
5. Chairperson can transfer members between groups
6. Members can self-withdraw (with financial settlement)

**Features:**
- Member listing with search and filters
- Member profile with financial snapshot (contributions, loans, fines, social fund)
- Member statement (PDF/CSV) with date range
- Member passbook PDF export
- Member transfer between groups
- Profile photo upload
- Sex and location fields

**Controller:** MemberController, UserController
**Database:** users, group_members, roles (pivot)
**Pages:** members/index, members/show, members/statement, members/passbook-pdf

### 9.2 Dashboard Module

**Purpose:** Role-specific overview dashboards with KPIs, charts, and activity feeds.

**Workflow:**
1. User logs in → redirected to role-appropriate dashboard
2. Dashboard loads cached statistics (60-second TTL)
3. Real-time data for charts and activity feeds
4. Notification bell polls every 10 seconds

**Features:**
- **Treasurer Dashboard:** Group balance, total contributions, social fund, outstanding loans, active loan count, pending fines, members in arrears, weekly collections, active members, repayments due, balance trend chart, recent transactions, outstanding obligations, today's tasks, group activity feed, personal stats
- **Chairperson Dashboard:** Group savings, social fund, active loans, outstanding balance, pending approvals, overdue items, active members, this week's contributions, this month's repayments, pending loan approvals, overdue obligations, recent business activity, pending join requests, group activity
- **Secretary Dashboard:** Upcoming meetings, meetings held, total members, attendance rate, last meeting stats, pending member actions, recent admin activity
- **Member Dashboard:** Total saved, social fund total, active loan balance, repayments made, amount due, pending fines, contributions this week, savings chart, personal activity, financial status, next meeting, guarantor requests, loan progress, overdue status

**Controller:** DashboardController
**Views:** dashboards/treasurer, dashboards/chairperson, dashboards/secretary, dashboards/member

### 9.3 Loans Module

**Purpose:** Complete loan lifecycle management with approval workflow, amortization schedules, and guarantor system.

**Workflow:**
1. Member applies for loan → validates eligibility (4 weeks active, max amount based on contributions)
2. Guarantors are notified and must approve/reject
3. Chairperson reviews and approves/rejects
4. On approval: amortization schedule generated (principal + interest split across duration_weeks)
5. Treasurer disburses loan → ledger entry created (OUT)
6. Member repays → treasurer records repayment → ledger entry (IN)
7. Amortization schedule updated (FIFO: payments allocated to earliest installments first)
8. When total_paid >= total_payable → loan marked as completed

**Business Rules:**
- Max loan = total confirmed weekly contributions - active/approved loan principal
- Must be active member for 4 weeks before applying
- Cannot have active loan when applying
- Interest = principal × interest_rate / 100
- Total payable = principal + interest
- Installment amount = total_payable / duration_weeks
- All guarantors must approve before chairperson can approve
- Repayment amount cannot exceed remaining balance

**Validation:** StoreLoanRequest validates amount (required|numeric|min:1), purpose (required|string|max:500), duration_weeks (nullable|integer|min:1|max:52), guarantor_ids (required|array|min:1).

**Controller:** LoanController, RepaymentController
**Services:** LoanService (applyForLoan, approveLoan, disburseLoan, rejectLoan, processRepayment, generateAmortizationSchedule, updateAmortizationStatus)
**Database:** loans, loan_repayments, loan_amortizations, loan_guarantors
**Pages:** loans/index, loans/create, loans/show, loans/edit, loans/pending, loans/guarantor-requests, repayments/create, repayments/index, repayments/select-loan

### 9.4 Repayments Module

**Purpose:** Track loan repayments with remaining balance calculations.

**Workflow:**
1. Treasurer selects a loan to record repayment
2. System shows total paid, remaining balance
3. Treasurer enters amount (validated against remaining)
4. Repayment recorded, amortization schedule updated
5. If fully paid → loan status changes to 'completed'

**Controller:** RepaymentController, LoanController (repay method)
**Database:** loan_repayments, loan_amortizations

### 9.5 Contributions Module

**Purpose:** Record and track member contributions (weekly, social fund, penalty types).

**Workflow:**
1. Treasurer records contribution for a member
2. System creates contribution record with 'confirmed' status
3. Event `ContributionCreated` fires → listener creates ledger entry (IN)
4. Audit log created
5. Notifications sent to contributor and group

**Features:**
- Individual contribution entry
- Bulk contribution entry (select multiple members, enter amounts)
- CSV/Excel export
- Filters: search by member name, type, status, date range
- Summary stats: contributions this week, this month, members paid, members not yet paid

**Business Rules:**
- Types: weekly (regular savings), social_fund (community fund), penalty (fine-related)
- Status: pending, confirmed, partial
- Treasurers see all group contributions; members see only their own

**Validation:** StoreContributionRequest validates user_id (required|exists:users,id), amount (required|numeric|min:1), type (required|in:weekly,social_fund,penalty), transaction_date (nullable|date), notes (nullable|string|max:500).

**Controller:** ContributionController, BulkContributionController
**Services:** ContributionService
**Database:** contributions
**Pages:** contributions/index, contributions/create, contributions/show, contributions/bulk

### 9.6 Social Fund Module

**Purpose:** Track social fund contributions and manage disbursements with approval workflow.

**Workflow:**
1. Members contribute to social fund (type: social_fund)
2. Any member can request disbursement
3. Chairperson approves/rejects request
4. Treasurer disburses approved amount
5. Balance validation: disbursement cannot exceed (total collected - total disbursed)

**Features:**
- Social fund contribution tracking
- Disbursement request with amount, purpose, description, beneficiary
- Three-step workflow: request → approve → disburse
- Balance dashboard: total collected, total disbursed, pending requests, available balance
- CSV export

**Controller:** SocialFundController, SocialFundDisbursementController
**Database:** contributions (type=social_fund), social_fund_disbursements
**Pages:** social-fund/index, social-fund/disbursements/index, social-fund/disbursements/create, social-fund/disbursements/show, social-fund/disbursements/pending

### 9.7 Meetings Module

**Purpose:** Schedule meetings, track attendance (manual + QR check-in), manage agenda items, assign action tasks, save minutes, export PDFs.

**Workflow:**
1. Secretary/chairperson creates meeting with title, date, location, optional agenda items
2. All members notified
3. During meeting: QR code displayed for check-in, or secretary marks attendance manually
4. Agenda items can be added/updated/removed during meeting
5. Action tasks assigned to members
6. Secretary saves minutes, optionally marks meeting as completed
7. Meeting minutes PDF exported

**Features:**
- Meeting CRUD with status tracking (scheduled, completed, cancelled)
- QR code check-in using SimpleQRCode
- MeetingCheckinToken with expiry (prevents reuse)
- Bulk attendance marking (present/absent/excused)
- Agenda items with ordering (reorderable)
- Action tasks with assignee, due date, and status (pending/in_progress/completed/cancelled)
- Meeting minutes text storage
- PDF export via DomPDF
- Attendance statistics (average rate, missed count)

**Controller:** MeetingController, MeetingCheckinController
**Database:** meetings, attendance, meeting_agenda_items, meeting_action_tasks, meeting_checkin_tokens
**Pages:** meetings/index, meetings/create, meetings/show, meetings/pdf, meetings/checkin-success, meetings/checkin-expired

### 9.8 Attendance Module

**Purpose:** Track member attendance at meetings.

**Features:**
- Present/absent/excused/late status
- QR code check-in with timestamp
- Manual bulk marking by secretary/chairperson
- Attendance report with per-member statistics
- Average attendance rate calculation

**Database:** attendance (meeting_id, user_id, status, checked_in_at)

### 9.9 Reports Module

**Purpose:** Generate comprehensive financial and operational reports.

**Available Reports:**

1. **Group Statement** — All ledger transactions with date range, totals (IN/OUT), current balance. PDF, CSV, HTML.
2. **Member Statement** — Individual member's contributions, loans, total saved, active loans. PDF, CSV.
3. **Loan Report** — All loans with amounts, repayments, outstanding balance. PDF, CSV, HTML.
4. **Overdue Repayments** — Loans with overdue amortization schedules. HTML, CSV.
5. **Fines Report** — All fines with status filter, pending/paid totals. HTML, CSV.
6. **Attendance Report** — Per-member attendance statistics (present/late/absent counts and rates). HTML, CSV.
7. **Loan Aging** — Loans categorized by overdue days (current, 30, 60, 90+ days). HTML, CSV.
8. **Profit & Loss** — Income vs expenses with date range. HTML.
9. **Financial Statement** — Total savings, social fund, fines, penalties, outstanding loans, cash in hand, total assets. HTML.
10. **Member Passbook** — Complete individual member financial history. HTML.

**Controller:** ReportController
**Pages:** reports/index, reports/group-statement, reports/member-statement, reports/loan-report, reports/overdue-repayments, reports/fines-report, reports/attendance-report, reports/loan-aging, reports/profit-loss, reports/financial-statement, reports/member-passbook

### 9.10 Notifications Module

**Purpose:** Multi-channel notification delivery (in-app always, email when configured, desktop when permitted, broadcast when available).

**Workflow:**
1. System event occurs (contribution recorded, loan approved, etc.)
2. NotificationService::notifyUser() called
3. Checks UserNotificationPreference — if in_app is disabled, notification skipped
4. Creates Notification record in database (in-app notification)
5. Fires NotificationCreated event → broadcasts via WebSocket (if configured)
6. If email preference enabled, sends queued email via NotificationMail mailable
7. Desktop notifications via Browser Notification API (client-side JavaScript)

**Features:**
- Notification bell in navbar with unread count (polls every 10 seconds)
- Dropdown with last 8 notifications
- Mark as read (individual + mark all)
- Delete notifications
- Per-user notification preferences (in_app, email toggles per category)
- Notification categories: loan, contribution, meeting, fine, social_fund, general
- Types: info, success, warning, error
- Reference tracking: notification links to source model (polymorphic)
- Email delivery via queued mailable with branded HTML template

**Controller:** NotificationController
**Services:** NotificationService
**Database:** notifications, user_notification_preferences
**Pages:** notifications/index

### 9.11 Settings Module

**Purpose:** DB-driven system configuration management.

**Features:**
- Key-value settings stored in `settings` table
- Accessible via global `setting($key, $default)` helper function
- Settings UI for chairperson to manage
- Used for: currency symbol, notification toggles, email settings, loan parameters

**Controller:** SettingsController
**Database:** settings
**Pages:** admin/settings/index

### 9.12 Profile Module

**Purpose:** User profile management.

**Features:**
- View profile with photo, name, email, phone, sex, location
- Change password (validates current password)
- Upload profile photo (stored in public/storage/profile-photos/)

**Controller:** AuthController (changePassword, updateProfilePhoto)
**Pages:** profile/show

---

## 10. Financial Engine

### 10.1 Contribution Calculations

**Weekly Contributions:**
- Amount set by group's `contribution_minimum` field (default: 10,000 TSh)
- Type: `weekly`
- Status: `confirmed` (immediately confirmed when treasurer records)
- Ledger entry: direction = IN, type = contribution

**Social Fund Contributions:**
- Amount set by group's `social_fund_amount` field (default: 2,000 TSh)
- Type: `social_fund`
- Status: `confirmed`
- Ledger entry: direction = IN, type = contribution

**Bulk Contributions:**
- Treasurer selects multiple members and enters amounts
- Each contribution processed individually with separate ledger entries

### 10.2 Loan Calculations

**Loan Application:**
- Principal: User-specified amount (validated against max loan amount)
- Interest Rate: Group's `interest_rate` field (default: 10%)
- Duration: User-specified `duration_weeks` (default: 4)
- Total Payable = Principal + (Principal × Interest Rate / 100)
- Example: 100,000 TSh at 10% for 4 weeks = 110,000 TSh total

**Max Loan Amount:**
```
maxLoan = Σ(confirmed weekly contributions for user in group) - Σ(active/approved loan principal for user in group)
```

**Amortization Schedule (generated on approval):**
```
installmentAmount = round(totalPayable / durationWeeks, 2)
principalPerInstallment = round(amount / durationWeeks, 2)
interestPerInstallment = round((totalPayable - amount) / durationWeeks, 2)
```

Each installment has:
- `installment_number`: 1 to duration_weeks
- `amount`: installmentAmount
- `principal`: principalPerInstallment
- `interest`: interestPerInstallment
- `paid_amount`: 0 (initially)
- `due_date`: approved_at + installment_number weeks
- `status`: pending

**Example:** 100,000 TSh loan at 10% for 4 weeks:
- Total payable: 110,000 TSh
- Per installment: 27,500 TSh (25,000 principal + 2,500 interest)
- Due dates: Week 1, Week 2, Week 3, Week 4 from approval

### 10.3 Repayment Processing

**FIFO Repayment Allocation:**
1. Payment amount is applied to the earliest unpaid installment first
2. If payment exceeds one installment, remainder flows to next installment
3. Each installment's `paid_amount` is updated
4. Status transitions: pending → partial (if partially paid), partial → paid (if fully paid), any → late (if past due_date)

**Completion Detection:**
- After each repayment, system checks: `totalPaid >= totalPayable`
- If true: loan status changes to 'completed', all notifications sent

### 10.4 Interest Calculation

Simple interest model:
```
interest = principal × (interest_rate / 100)
total_payable = principal + interest
interest_per_installment = interest / duration_weeks
```

Interest rate is set at group level and applied uniformly. No compound interest or declining balance calculation.

### 10.5 Remaining Balance

**Loan Balance:**
```
remaining = total_payable - Σ(all repayment amounts)
```

**Amortization Status Update:**
The `updateAmortizationStatus()` method recalculates all installment statuses after each repayment by iterating through installments in order and allocating payments FIFO.

### 10.6 Ledger System

**Double-Entry Inspired Ledger:**
Every financial transaction creates a ledger entry with:
- `balance_before`: Group balance before transaction
- `direction`: IN (money flowing in) or OUT (money flowing out)
- `amount`: Transaction amount
- `balance_after`: Calculated as `balance_before + amount` (IN) or `balance_before - amount` (OUT)
- `reference_type` + `reference_id`: Polymorphic link to source model

**Balance Calculation:**
```
groupBalance = last ledger entry's balance_after for the group
```

**Transaction Types:**
| Type | Direction | Trigger |
|------|-----------|---------|
| contribution | IN | Contribution recorded |
| loan_disbursement | OUT | Loan disbursed |
| loan_repayment | IN | Loan repayment recorded |
| fine | IN | Fine applied |
| withdrawal | OUT | Member withdrawal |
| dividend | OUT | Dividend distribution |
| *_reversal | Opposite | Entry reversal (on delete) |

**Reversal Mechanism:**
When a contribution or loan is deleted, `LedgerService::reverseEntry()` creates a reversal entry with the opposite direction, preserving the audit trail while correcting the balance.

### 10.7 Dividend Calculation

**Formula:**
```
profitShare = groupBalance × 0.30  (30% of group balance)
totalShares = Σ(all confirmed contributions in group)
memberSharePercent = memberContributions / totalShares
memberDividend = memberSharePercent × profitShare
```

**Distribution:**
- Creates ledger entry (OUT, type: dividend) for each eligible member
- Sends individual notification to each member
- Logs audit entry for the distribution event

### 10.8 Penalties (Fines)

**Types:**
- `late_contribution` — For late weekly contributions
- `missed_meeting` — For missing meetings
- `late_loan` — For late loan repayments

**Application:**
- Treasurer manually creates fines
- Each fine creates a ledger entry (IN, type: fine)
- Status: pending → paid (when treasurer marks as paid)
- Fines reduce net withdrawal amount

**Automated Penalties:**
- `ApplyLatePenalties` artisan command runs nightly
- Checks for overdue loan amortization schedules
- Automatically creates fine records for late payments

---

## 11. Notifications

### 11.1 Triggers

Notifications are triggered by the following events:

| Event | Notification |
|-------|-------------|
| User registers | Default notification preferences created |
| Contribution recorded | Contributor notified + group notified (weekly type) |
| Contribution updated | Contributor notified + group notified |
| Contribution deleted | Contributor notified + group notified |
| Loan applied | Applicant notified + chairperson + treasurer notified |
| Loan approved | Applicant notified + treasurer + chairperson + group notified |
| Loan rejected | Applicant notified + treasurer + group notified |
| Loan disbursed | Applicant notified + group notified |
| Loan completed | Applicant notified + chairperson + group notified |
| Repayment recorded | Applicant notified + chairperson + treasurer notified |
| Guarantor request | Guarantor notified |
| Guarantor responded | Borrower + chairperson notified |
| Fine applied | Member notified + group notified |
| Fine paid | Member + treasurer + chairperson + group notified |
| Meeting scheduled | All group members notified |
| Meeting updated | All group members notified |
| Meeting cancelled | All group members notified |
| Meeting completed | All group members notified |
| Meeting minutes saved | All group members notified |
| Agenda item added/updated/removed | All group members notified |
| Action task assigned | Assignee notified |
| Action task status updated | Assignee notified |
| Social fund request | Chairperson + group notified |
| Social fund approved | Requester + treasurer + group notified |
| Social fund disbursed | Requester + group notified |
| Social fund rejected | Requester + group notified |
| Dividend received | Each member notified |
| Dividends distributed | Group notified |
| Member withdrawal | Chairperson + group notified |
| Membership approved | Applicant + treasurer + group notified |
| Membership rejected | Applicant notified |
| Payment received | Applicant + chairperson + treasurer notified |

### 11.2 Delivery Channels

1. **In-App (Always):** Notification record created in `notifications` table. Displayed in notification bell dropdown and notifications page.

2. **Email (Conditional):** Sent via `NotificationMail` mailable if user's notification preference for email is enabled. Uses `Mail::to()->send()` (queued if configured).

3. **Desktop (Browser API):** Client-side JavaScript requests Browser Notification API permission. On receiving new notification (via polling), displays desktop notification if permitted.

4. **Broadcast (WebSocket):** `NotificationCreated` event fires → Laravel Echo broadcasts to user's private channel. Falls back to polling if WebSocket not configured.

### 11.3 Who Receives Notifications

- **Individual:** Specific user (e.g., loan applicant, fine recipient)
- **Role-based:** All users with a specific role in a group (e.g., all treasurers, all chairpersons)
- **Group-wide:** All active members of a group (with optional exclusion of the triggering user)

### 11.4 Smart Polling

The notification bell in the navbar polls `/notifications/unread-count` every 10 seconds via JavaScript. The dropdown fetches `/notifications/dropdown` on click. Both return JSON with unread count and notification data.

---

## 12. Reports

### 12.1 Available Reports

| # | Report | Formats | Filters | Key Calculations |
|---|--------|---------|---------|-----------------|
| 1 | Group Statement | PDF, CSV, HTML | date_from, date_to | Total IN, Total OUT, Balance |
| 2 | Member Statement | PDF, CSV | user_id, date_from, date_to | Total saved, Active loans |
| 3 | Loan Report | PDF, CSV, HTML | — | Total loaned, Total repaid, Outstanding |
| 4 | Overdue Repayments | HTML, CSV | date_from, date_to | Overdue count, Total outstanding |
| 5 | Fines Report | HTML, CSV | status | Total pending, Total paid |
| 6 | Attendance Report | HTML, CSV | date_from, date_to | Per-member present/late/absent counts |
| 7 | Loan Aging | HTML, CSV | — | Buckets: current, 30, 60, 90+ days |
| 8 | Profit & Loss | HTML | date_from, date_to | Income, Expenses, Net Income |
| 9 | Financial Statement | HTML | — | Savings, Social fund, Fines, Loans, Assets |
| 10 | Member Passbook | HTML | user_id, date_from, date_to | Complete member financial history |

### 12.2 Export Formats

**PDF:** Generated using DomPDF (`Barryvdh\DomPDF\Facade\Pdf::loadView()`). Renders Blade templates with inline CSS for professional formatting. Downloaded as PDF file.

**CSV:** Generated manually with proper escaping (quotes doubled, special characters prefixed with tab). Returned as `text/csv` response with `Content-Disposition: attachment`.

**Excel:** Generated using Maatwebsite/Excel with export classes (ContributionsExport, LoansExport, FinesExport, MembersExport, LedgerExport). Implements FromQuery, WithHeadings, WithMapping, WithStyles interfaces.

**HTML:** Rendered as regular Blade views for browser display and printing.

### 12.3 CSV Sanitization

All CSV exports use a `sanitizeCsv()` method that:
- Doubles quotes (`"` → `""`)
- Prefixes values starting with `=`, `+`, `-`, `@`, tab, or carriage return with a tab character to prevent CSV injection

---

## 13. Validation

### 13.1 Client-Side Validation

- HTML5 `required` attribute on required fields
- `type` attributes for email, number, date inputs
- `min`, `max` attributes for numeric ranges
- `maxlength` for text fields
- Alpine.js for dynamic form interactions
- Tailwind CSS for visual feedback (error states)

### 13.2 Server-Side Validation

All form submissions validated using Laravel's validation system:

**Form Request Classes:**
- `StoreContributionRequest` — Validates user_id, amount, type, transaction_date, notes
- `StoreLoanRequest` — Validates amount, purpose, duration_weeks, guarantor_ids
- `StoreUserRequest` — Validates name, email, phone, password, roles, group_id

**Inline Validation (in controllers):**
- Login: email (required|email), password (required)
- Registration: name (required|string|max:255), email (required|email|unique:users), password (required|string|min:8|confirmed)
- Meeting: title (required|string|max:255), meeting_date (required|date|after:30min ago)
- Fine: user_id (required|exists:users,id), type (required|in:...), amount (required|numeric|min:1)
- Repayment: amount (required|numeric|min:1|max:{remaining})
- Chat message: message (required_without:attachment|nullable|string|max:2000), attachment (nullable|file|max:5120|mimes:...)

### 13.3 Business Validation

**Loan Application:**
- Max loan amount check (contributions - active loans)
- 4-week membership requirement
- No existing active loan check
- At least one guarantor required

**Loan Approval:**
- All guarantors must have approved status

**Loan Disbursement:**
- Loan must be in 'approved' status

**Repayment:**
- Amount cannot exceed remaining balance (total_payable - total_paid)

**Social Fund Disbursement:**
- Amount cannot exceed available balance (total collected - total disbursed)
- Must be in 'pending' status for approval
- Must be in 'approved' status for disbursement

**Withdrawal:**
- Net payable must be non-negative (savings - loans - fines - social fund)

**Membership:**
- Group capacity check (max_members) on approval

---

## 14. Security

### 14.1 Authentication Security

- Passwords hashed with bcrypt via Eloquent `'password' => 'hashed'` cast
- CSRF token verification on all web forms (VerifyCsrfToken middleware)
- Session-based auth with secure session management
- Rate limiting on login: 10 attempts per minute (`throttle:10,1`)
- Rate limiting on registration: 3 attempts per 60 minutes (`throttle:3,60`)
- Remember me uses secure random tokens

### 14.2 Authorization Security

- Role-based middleware on all protected routes
- Membership status middleware prevents pending members from accessing the system
- Policies for Groups, Loans, WithdrawalRequests
- Inline authorization checks for fine-grained control
- Ownership checks (users can only access their own data unless they have elevated roles)

### 14.3 CSRF Protection

- Laravel's `VerifyCsrfToken` middleware in the `web` middleware group
- All POST/PUT/PATCH/DELETE forms include `@csrf` directive
- AJAX requests include CSRF token in headers

### 14.4 Mass Assignment Protection

All models define `$fillable` arrays specifying which fields can be mass-assigned. No `$guarded` usage (all models use explicit allowlisting).

### 14.5 SQL Injection Prevention

- All database queries use Eloquent ORM with parameterized queries
- Query builder methods use parameter binding
- No raw SQL with user input interpolation
- `whereHas` with closure-based queries

### 14.6 Password Hashing

Bcrypt hashing via Laravel's built-in Hash facade, configured through Eloquent model cast. No plaintext passwords stored. Password reset tokens are hashed.

### 14.7 Validation

- Server-side validation on all inputs (Form Requests + inline validation)
- Type hints on controller parameters (Route Model Binding)
- Existence validation (`exists:users,id`) on foreign key references
- Enum validation on status/type fields

### 14.8 Middleware Security

- `TrustProxies` — Handles proxy headers correctly
- `HandleCors` — CORS configuration
- `PreventRequestsDuringMaintenance` — Maintenance mode
- `ValidatePostSize` — Prevents large POST attacks
- `TrimStrings` — Strips whitespace from inputs
- `ConvertEmptyStringsToNull` — Normalizes empty inputs
- `EncryptCookies` — Encrypts session cookies
- `SetCacheHeaders` — Cache control headers

### 14.9 Session Protection

- Session-based authentication with secure cookie handling
- Session regeneration on login
- Session invalidation on logout
- Remember token rotation

### 14.10 File Upload Security

- Profile photos: validated as image types, stored in `public/storage/profile-photos/`
- Chat attachments: validated as specific MIME types (jpg, jpeg, png, gif, webp, pdf, doc, docx, xls, xlsx, txt, csv), max 5MB
- File type validation using Laravel's `mimes` rule
- Files stored with `store()` method which generates unique filenames

### 14.11 API Security

- Sanctum token authentication for all API routes
- Rate limiting: 60 requests per minute general, 5 per minute for login, 3 per 60 minutes for registration
- Token-based stateless authentication

---

## 15. APIs

### 15.1 Authentication API

**POST /api/v1/auth/login**
- Rate limit: 5/minute
- Request: `{ email, password }`
- Response: `{ success, data: { user, token } }`

**POST /api/v1/auth/register**
- Rate limit: 3/60 minutes
- Request: `{ name, email, password, password_confirmation }`
- Response: `{ success, data: { user, token } }`

**POST /api/v1/auth/logout**
- Auth: Sanctum token
- Response: `{ success, message }`

### 15.2 Users API

**GET /api/v1/users**
- Auth: Sanctum token
- Response: Paginated users with roles and groups (UserResource)

**GET /api/v1/users/{user}**
- Auth: Sanctum token
- Response: Single user with roles, groups, contributions, loans (UserResource)

### 15.3 Groups API

**GET /api/v1/groups**
- Auth: Sanctum token
- Response: Paginated groups with member count (GroupResource)

**GET /api/v1/groups/{group}**
- Auth: Sanctum token
- Response: Single group with members and contributions (GroupResource)

### 15.4 Contributions API

**GET /api/v1/contributions**
- Auth: Sanctum token
- Response: Paginated contributions with user and group (ContributionResource)

**GET /api/v1/contributions/{contribution}**
- Auth: Sanctum token
- Response: Single contribution (ContributionResource)

### 15.5 Loans API

**GET /api/v1/loans**
- Auth: Sanctum token
- Response: Paginated loans with user, group, repayments (LoanResource)

**GET /api/v1/loans/{loan}**
- Auth: Sanctum token
- Response: Single loan with repayments (LoanResource)

### 15.6 Ledger API

**GET /api/v1/ledger**
- Auth: Sanctum token
- Response: Paginated ledger entries with user (LedgerResource)

### 15.7 Audit Logs API

**GET /api/v1/audit-logs**
- Auth: Sanctum token
- Response: Paginated audit logs with user (AuditLogResource)

### 15.8 Notifications API

**GET /api/v1/notifications**
- Auth: Sanctum token
- Response: Paginated notifications for authenticated user

### 15.9 API Response Format

All API responses use the `ApiResponse` helper:
- `ApiResponse::paginated($paginator, $resourceClass)` — Wraps paginated results
- `ApiResponse::success($data)` — Wraps success responses

Response format:
```json
{
  "success": true,
  "data": { ... },
  "meta": { "current_page", "last_page", "per_page", "total" }
}
```

---

## 16. Packages

### 16.1 Laravel Framework ^10.10

Core PHP framework providing MVC architecture, routing, ORM (Eloquent), template engine (Blade), authentication, authorization, queue system, event system, middleware, and artisan CLI.

### 16.2 Laravel Sanctum ^3.3

Provides simple token-based authentication for API routes and SPA authentication via cookies. Used for:
- API token generation and verification
- SPA cookie-based authentication
- Token ability scoping (not currently used but available)

### 16.3 DomPDF (barryvdh/laravel-dompdf ^3.1)

Generates PDF documents from Blade views. Used for:
- Group statement PDF
- Member statement PDF
- Loan report PDF
- Meeting minutes PDF
- Member passbook PDF

Renders HTML/CSS to PDF with inline styles for professional formatting.

### 16.4 Maatwebsite Excel ^3.1

Provides Excel and CSV export/import functionality. Used for:
- ContributionsExport — Contributions data with headings, mapping, styles
- LoansExport — Loans data with headings, mapping, styles
- FinesExport — Fines data
- MembersExport — Members data
- LedgerExport — Ledger data

Implements FromQuery, WithHeadings, WithMapping, WithStyles interfaces.

### 16.5 SimpleQRCode ^4.2

Generates QR codes for meeting check-in URLs. Used in:
- `MeetingController::show()` — Generates QR code SVG for meeting check-in URL
- Size: 200×200 pixels
- Output: SVG format for inline display

### 16.6 Guzzle ^7.2

HTTP client library. Used by Laravel for various HTTP operations. Available for future API integrations.

### 16.7 Laravel Tinker ^2.8

REPL for interacting with the application via command line. Development tool.

### 16.8 Dev Dependencies

- **PHPUnit ^10.1** — Unit and feature testing
- **Faker ^1.9.1** — Test data generation
- **Laravel Pint ^1.0** — Code style enforcement (PSR-12)
- **Laravel Sail ^1.18** — Docker development environment
- **Mockery ^1.4.4** — Mock object framework for testing
- **Collision ^7.0** — Error reporting for CLI
- **Spatie Laravel Ignition ^2.0** — Enhanced error debugging page

---

## 17. Seeder

### 17.1 DatabaseSeeder Execution Order

```php
$this->call([
    RoleSeeder::class,
    UserSeeder::class,
    GroupSeeder::class,
    ContributionSeeder::class,
    LoanSeeder::class,
    LedgerSeeder::class,
    MeetingSeeder::class,
    MeetingAgendaSeeder::class,
    FineSeeder::class,
    NoticeSeeder::class,
    SavingsGoalSeeder::class,
    SocialFundDisbursementSeeder::class,
    JoinRequestSeeder::class,
    LoanGuarantorSeeder::class,
    WithdrawalRequestSeeder::class,
    AuditSeeder::class,
    NotificationSeeder::class,
    UserNotificationPreferenceSeeder::class,
]);
```

### 17.2 Seeded Data

| Seeder | Records | Purpose |
|--------|---------|---------|
| RoleSeeder | 4 roles | chairperson, treasurer, secretary, member |
| UserSeeder | 25 users | 4 demo users (rehema, asha, juma, neema) + 21 members with realistic names |
| GroupSeeder | 1 group | "Tanzania VICOBA Group" with standard settings |
| ContributionSeeder | ~100+ contributions | 10 weeks of contributions across all members (weekly + social_fund types) |
| LoanSeeder | 4 loans | Various statuses (active, pending, completed, approved) |
| LedgerSeeder | ~50+ entries | Financial ledger entries matching contributions and loans |
| MeetingSeeder | ~5 meetings | Past and upcoming meetings with various statuses |
| MeetingAgendaSeeder | ~10 items | Agenda items for meetings |
| FineSeeder | ~8 fines | Various types (late_contribution, missed_meeting, late_loan) with mixed statuses |
| NoticeSeeder | ~3 notices | Group announcements |
| SavingsGoalSeeder | ~5 goals | Personal savings goals for demo users |
| SocialFundDisbursementSeeder | ~2 disbursements | Social fund requests with various statuses |
| JoinRequestSeeder | ~3 requests | Pending and completed join requests |
| LoanGuarantorSeeder | ~4 guarantors | Guarantor records for loan applications |
| WithdrawalRequestSeeder | ~2 requests | Pending and approved withdrawal requests |
| AuditSeeder | ~20 entries | Sample audit log entries |
| NotificationSeeder | ~15 entries | Sample notifications for demo users |
| UserNotificationPreferenceSeeder | 25×categories | Default notification preferences for all users |

### 17.3 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Chairperson | rehema@gmail.com | password |
| Treasurer | asha@gmail.com | password |
| Secretary | juma@gmail.com | password |
| Member | neema@gmail.com | password |

### 17.4 Relationships in Seeded Data

- Each user assigned to the default group with appropriate role
- Contributions linked to users and group
- Loans linked to users and group with matching repayments
- Ledger entries linked to contributions and loans
- Meetings linked to group with attendance records
- Fines linked to users and group
- Audit logs linked to users
- Notifications linked to users

---

## 18. Challenges

### 18.1 Technical Challenges

1. **Amortization Schedule Generation:** Implementing FIFO repayment allocation across multiple installments required careful iteration logic to handle partial payments, overflow to next installments, and status transitions (pending → partial → paid → late).

2. **Financial Ledger Integrity:** Ensuring the double-entry-inspired ledger maintains correct balance_before/balance_after values across concurrent transactions required wrapping all write operations in `DB::transaction()` blocks.

3. **Multi-Channel Notification System:** Designing a system that always saves to database first (in-app), then conditionally sends email (based on user preferences) and broadcasts via WebSocket required careful orchestration in `NotificationService`.

4. **Role-Based Dashboard Rendering:** Four distinct dashboards with different KPIs, charts, and activity feeds required significant code in `DashboardController` with caching to maintain performance.

5. **Meeting QR Check-In:** Implementing time-limited, single-use QR tokens for meeting check-in required creating a `MeetingCheckinToken` model with expiry and usage tracking.

6. **Single-Group Architecture:** The system was designed for single-group mode (using `defaultGroup()` helper), which simplified many queries but limited multi-group support.

### 18.2 Architecture Decisions

1. **Service Layer Pattern:** Business logic extracted into 5 service classes to keep controllers thin and enable testability.

2. **Repository Pattern:** Data access abstracted into repository classes for consistency and potential future switching of data sources.

3. **Event-Driven Side Effects:** Ledger entries and audit logs created via event listeners (ContributionCreated, LoanApproved) rather than directly in services, enabling loose coupling.

4. **Cache-First Dashboard:** Dashboard statistics cached with 60-120 second TTL to reduce database load on frequently accessed pages.

5. **In-App-First Notifications:** All notifications save to database before attempting external delivery, ensuring no notification is lost even if email/WebSocket fails.

### 18.3 Interesting Implementations

1. **Loan Eligibility Engine:** Multi-factor eligibility check combining membership duration, contribution history, existing loan status, and maximum loan calculation.

2. **Dividend Distribution Algorithm:** Proportional distribution based on individual contribution share of total group contributions, applied to 30% of group balance.

3. **Net Withdrawal Calculation:** Complex calculation subtracting outstanding loans, unpaid fines, and social fund contributions from total savings to determine net payable amount.

4. **CSV Injection Prevention:** All CSV exports sanitize values to prevent formula injection attacks (prefixing dangerous characters with tabs).

5. **Typing Indicator System:** Cache-based typing detection for group chat using timestamps stored in Laravel Cache with 5-second expiry.

---

## 19. Limitations

### 19.1 Current Limitations

1. **No Real Mobile Money Integration** — Payments (contributions, loan repayments, fines) are simulated. No actual M-Pesa, Tigo Pesa, or Airtel Money API integration. LipaNamba payments are recorded manually.

2. **No SMS Notifications** — The system does not integrate with SMS providers (Africa's Talking, Twilio). All notifications are in-app or email only.

3. **No Multi-Tenancy** — The system uses a `defaultGroup()` helper that returns the first group. It is not designed to support multiple independent VICOBA groups in a single installation.

4. **No Real-Time WebSocket** — While Laravel Echo and Pusher are included in the frontend dependencies, the WebSocket broadcast channel (`channels.php`) is minimal. Real-time updates fall back to 10-second polling.

5. **No Mobile Application** — The system is web-only. The REST API exists but has no mobile client consuming it.

6. **No AI/ML Features** — No fraud detection, anomaly detection, savings prediction, or loan scoring algorithms.

7. **PDF Desktop-Optimized** — Generated PDFs are designed for desktop viewing and printing, not mobile-optimized.

8. **No Automated Late Penalty Application** — While the `ApplyLatePenalties` artisan command exists, its implementation is basic and does not cover all edge cases.

9. **No Backup to Cloud** — The `BackupDatabaseCommand` exists but S3/cloud storage integration is not fully configured.

10. **No Two-Factor Authentication** — Standard password-only authentication without 2FA support.

11. **Limited API Coverage** — The REST API is read-only (GET endpoints only). No write endpoints for contributions, loans, or other operations.

12. **No Comprehensive Test Suite for All Workflows** — While 100 tests pass (228 assertions), not all user flows and edge cases are covered.

### 19.2 Missing Features

1. Multi-group support with group switching
2. Mobile money API integration (M-Pesa, Tigo Pesa)
3. SMS notification integration
4. Two-factor authentication
5. Bulk notification sending
6. Advanced reporting with charts and visualizations
7. Member transfer between groups with full financial history
8. Recurring contribution automation (partially implemented via artisan command)
9. Loan scoring and risk assessment
10. Financial forecasting and analytics

### 19.3 Future Improvements

1. Mobile application (React Native / Flutter) consuming the existing REST API
2. M-Pesa integration via Vodacom API for real mobile money transactions
3. SMS notifications via Africa's Talking API
4. Cloud deployment on AWS/DigitalOcean with CI/CD pipeline
5. Laravel Reverb for true WebSocket real-time updates
6. AI-based anomaly detection for fraud prevention
7. Multi-tenancy support for independent VICOBA groups
8. Blockchain-style ledger verification for tamper-proof financial records
9. Advanced loan scoring with member history analysis
10. Multi-language support beyond English/Swahili
11. Offline Progressive Web App (PWA) capabilities
12. Comprehensive API documentation with OpenAPI/Swagger

---

*Document generated through complete codebase inspection. All information is derived from source code analysis of the VICOBA Digital Management System project.*
