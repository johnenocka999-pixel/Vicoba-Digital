# IMPLEMENTATION EVIDENCE

## VICOBA Digital Management System

---

## 1. Project Completion Summary

The VICOBA Digital Management System is a fully implemented web application built on the Laravel 10 framework (PHP 8.1+). The system manages all operational aspects of a Village Community Bank (VICOBA) group, including membership, contributions, loans, repayments, fines, social fund, meetings, attendance, notifications, reporting, and inter-member communication.

**Overall Implementation Status:** Complete. All core modules and supporting features are implemented with working controllers, models, migrations, seeders, views, routes, and business logic. The system is functional end-to-end.

**Modules Implemented:**
- Authentication and authorization (role-based access control with four roles)
- Dashboard views (role-specific for Chairperson, Treasurer, Secretary, Member)
- Member management
- Contributions (weekly, social fund, penalties, bulk entry)
- Loans (application, approval workflow, disbursement, amortization schedule, repayment)
- Repayments
- Fines (issuance, payment, automated late penalties)
- Social Fund (contributions, disbursement requests, approval workflow)
- Meetings (creation, attendance, check-in via QR code, minutes, agenda, action tasks, PDF export)
- Notifications (in-app, email, user preferences, dropdown, unread count)
- Reports (group statement, member statement, loan report, fines, attendance, profit/loss, financial statement, loan aging, member passbook)
- Group Chat (real-time polling, reactions, replies, attachments)
- Personal Chat (inbox, one-on-one conversations, attachments)
- Notices (CRUD with publish/draft workflow)
- Audit logging
- Transaction ledger
- Dividends (calculate and distribute)
- Withdrawals (request, approval, membership deactivation)
- Savings Goals (track personal savings targets)
- Join Requests (new member onboarding with payment confirmation)
- Lipa Namba (M-Pesa integration records for payments)
- Loan Guarantors (request, respond, workflow)
- Settings management
- Group rules
- Language switching (English/Swahili)
- Profile management (password change, photo upload)
- CSV and Excel export (Maatwebsite/Excel)
- PDF generation (Barryvdh/DomPDF)
- QR code generation (SimpleSoftwareIO/Simple-Qrcode)
- Art commands for automated tasks (late penalties, meeting reminders, fine reminders, notifications cleanup, database backup)

**Technologies Used:**
- **Backend:** Laravel 10.10, PHP 8.1+
- **Frontend:** Blade templates, Tailwind CSS, Alpine.js, Chart.js
- **Database:** MySQL 8 (vicoba_db)
- **Authentication:** Laravel Sanctum (API), session-based (web)
- **PDF Generation:** barryvdh/laravel-dompdf 3.1
- **Excel Export:** maatwebsite/excel 3.1
- **QR Code:** simplesoftwareio/simple-qrcode 4.2
- **Caching:** File-based caching
- **Queue:** Database queue driver
- **Session:** File-based sessions

**Architecture:** The application follows the MVC pattern with a service layer (Services), repository pattern (Repositories), form requests for validation, policies for authorization, event/listener architecture, and Blade component-based views.

**Deployment:** Local development with Laravel's built-in server (`php artisan serve`), MySQL database, and Vite asset compilation.

---

## 2. Authentication Implementation

### Login
- **Controller:** `App\Http\Controllers\Auth\AuthController::login` (`app/Http/Controllers/Auth/AuthController.php:30`)
- Validates `email` (required|email) and `password` (required).
- Checks `is_active` flag on the user account; returns error if deactivated.
- Uses `Auth::attempt()` with optional `$request->boolean('remember')` for Remember Me.
- On success, regenerates session, preserves locale setting, logs audit entry.
- Handles QR check-in redirect: if a `checkin_token` exists in session, redirects to meeting check-in after login.
- Checks membership status: if `pending`, redirects to `/pending` page.
- Role-based redirection via `redirectBasedOnRole()` method (`AuthController.php:231`): Chairperson, Treasurer, Secretary, or Member dashboard.
- Throttle middleware: `throttle:10,1` on POST `/login`.

### Logout
- **Controller:** `AuthController::logout` (`AuthController.php:70`)
- Logs audit entry, calls `Auth::logout()`, invalidates session, regenerates CSRF token.
- Redirects to login page.

### Registration
- **Controller:** `AuthController::register` (`AuthController.php:85`)
- Validates: `name` (required|string|max:255), `email` (required|email|unique:users), `phone` (nullable with regex), `sex` (nullable|in:male,female), `location` (nullable|string), `password` (required|min:8|confirmed with uppercase+lowercase+digit regex).
- Creates user with hashed password in a DB transaction.
- Attaches `member` role.
- Creates `GroupMember` record with `pending` status.
- Creates `JoinRequest` record with registration fee from group settings.
- Notifies all chairpersons of the new join request.
- Notifies all group members of a new member.
- Logs audit entry.

### Forgot Password
- **Controller:** `App\Http\Controllers\Auth\ForgotPasswordController`
- Routes: `GET /forgot-password` (show form), `POST /forgot-password` (send reset link).
- Routes: `GET /reset-password/{token}` (show reset form), `POST /reset-password` (update password).
- Uses Laravel's built-in `Password` broker.

### Password Reset
- Implemented through `ForgotPasswordController` using standard Laravel password reset flow.

### Remember Me
- Login form includes a `remember` checkbox.
- `Auth::attempt($credentials, $request->boolean('remember'))` persists the session.

### Session Handling
- Session driver: `file`, lifetime: 480 minutes (8 hours).
- Session regeneration on login (`$request->session()->regenerate()`).
- Session invalidation on logout.
- Locale preserved in session across login/logout.

### Role Redirection
- After login, user is redirected to their role-specific dashboard via `redirectBasedOnRole()`.
- The `/dashboard` route calls `DashboardController::redirect()` which performs the same role check.

### Middleware
- `auth` — required for all authenticated routes.
- `guest` — required for login/register routes.
- `role:chairperson` — admin-only routes.
- `role:treasurer` — treasurer-only routes.
- `role:secretary` — secretary-only routes.
- `role:member` — member-only routes.
- `membership.active` — redirects pending members to the pending page.
- `throttle:10,1` — rate limiting on login.
- `throttle:5,1` and `throttle:3,60` on API auth endpoints.

### Validation
- Server-side validation on all forms using Laravel's `$request->validate()`.
- Custom `StoreContributionRequest` and `StoreLoanRequest` form request classes for contribution and loan validation.

---

## 3. Authorization Implementation

### Role-Based Access Control
- **Four roles:** Chairperson, Treasurer, Secretary, Member.
- Roles stored in `roles` table, linked to users via `role_user` pivot table.
- Model method: `User::hasRole(string $role)` checks `$this->roles->contains('name', $role)`.

### Permissions by Role

| Feature | Chairperson | Treasurer | Secretary | Member |
|---|---|---|---|---|
| Dashboard | Yes | Yes | Yes | Yes |
| Approve Loans | Yes | No | No | No |
| Disburse Loans | Yes | Yes | No | No |
| Record Contributions | No | Yes | No | No |
| Record Repayments | No | Yes | No | No |
| Manage Users/Groups | Yes | No | No | No |
| Manage Roles | Yes | No | No | No |
| Manage Settings | Yes | No | No | No |
| View Audit Logs | Yes | No | No | No |
| Create Meetings | No | No | Yes | No |
| Mark Attendance | No | No | Yes | No |
| Export Meeting PDF | No | No | Yes | Yes |
| Manage Join Requests | Yes | No | No | No |
| Approve Disbursements | Yes | No | No | No |
| Disburse Social Fund | No | Yes | No | No |
| Approve Withdrawals | Yes | No | No | No |
| Issue Fines | No | Yes | No | No |
| Mark Fines Paid | No | Yes | No | No |
| Manage Notices | Yes | No | Yes | No |
| Manage Group Rules | Yes | No | No | No |
| View Reports | Yes | Yes | Yes | No |
| View Ledger | No | Yes | No | No |
| Manage Dividends | No | Yes | No | No |
| Create Members | No | No | Yes | No |
| View Own Contributions | Yes | Yes | Yes | Yes |
| View All Contributions | Yes | Yes | No | No |
| Apply for Loans | Yes | Yes | Yes | Yes |
| Request Withdrawals | No | No | No | Yes |
| Create Savings Goals | Yes | Yes | Yes | Yes |

### Protected Routes
- Chairperson-only routes grouped under `/admin` with `role:chairperson` middleware.
- Secretary routes under `/secretary` with `role:secretary,chairperson` middleware.
- Treasurer-specific write operations (contributions, repayments, fines) protected with `role:treasurer`.
- Reports routes protected with `role:treasurer,chairperson,secretary`.
- Dividends routes protected with `role:treasurer`.
- Withdrawal requests for members protected with `role:member`.
- Member data isolation: members can only view their own contributions, loans, fines (enforced in controllers and via query filters).

### Policies
- `WithdrawalRequestPolicy::approve` — only chairperson can approve, and only for their group.
- `LoanPolicy` and `GroupPolicy` are defined in `app/Policies/`.
- Authorization checks in controllers (e.g., `abort(403)` for unauthorized access).

### Navigation Restrictions
- Sidebar navigation (`resources/views/layouts/sidebar.blade.php`) dynamically renders menu items based on the authenticated user's role.
- Officers (chairperson/treasurer/secretary) see different sidebar sections than pure members.
- Admin-only sections (Join Requests, Disbursement Approvals, Loan Approvals, Settings, Audit Log) only visible to Chairperson.

### Dashboard Separation
- Each role has a completely separate dashboard view and controller method.
- Chairperson: `dashboards/chairperson.blade.php` — shows pending loans, overdue items, group savings, active loans, pending approvals.
- Treasurer: `dashboards/treasurer.blade.php` — shows financial summary, recent transactions, chart, outstanding obligations.
- Secretary: `dashboards/secretary.blade.php` — shows meeting statistics, attendance rates, recent admin activity.
- Member: `dashboards/member.blade.php` — shows personal savings, active loan, amount due, upcoming meetings, activity feed.

---

## 4. Dashboard Implementation

### Chairperson Dashboard
- **View:** `resources/views/dashboards/chairperson.blade.php`
- **Controller:** `DashboardController::chairperson()` (`app/Http/Controllers/DashboardController.php:287`)
- **Purpose:** Administrative overview of group operations.
- **Widgets/Cards:** Group Savings, Social Fund balance, Active Loans, Outstanding Loan Balance, Pending Loan Approvals, Overdue Items, Active Members, Members with Overdue, Members with Active Loans, This Week's Contributions, This Month's Repayments, Upcoming Meetings.
- **Tables:** Pending loan applications (with borrower name, amount, date, action buttons).
- **Recent Activities:** Audit log entries from business models (Contribution, Loan, LoanRepayment, Meeting, Fine, GroupMember).
- **Overdue Obligations:** List of pending fines with member name, amount, days overdue.
- **Personal Stats:** My contributions, my social fund, my loan balance, my repayments, pending fines.
- **Group Activity Feed:** Aggregated feed from contributions, loans, repayments, fines, meetings.

### Treasurer Dashboard
- **View:** `resources/views/dashboards/treasurer.blade.php`
- **Controller:** `DashboardController::treasurer()` (`DashboardController.php:47`)
- **Purpose:** Financial operations overview.
- **Widgets/Cards:** Group Balance, Total Contributions, Social Fund, Outstanding Loans, Active Loan Count, Pending Fines, Members in Arrears, Weekly Collections, Active Members, Repayments Due.
- **Charts:** Balance trend chart (Chart.js) from transaction ledger data (last 10 data points).
- **Tables:** Recent transactions from ledger.
- **Outstanding Obligations:** Pending fines list.
- **Today's Tasks:** Overdue repayments count, unpaid social fund entries, pending contributions.

### Secretary Dashboard
- **View:** `resources/views/dashboards/secretary.blade.php`
- **Controller:** `DashboardController::secretary()` (`DashboardController.php:375`)
- **Purpose:** Meeting and membership management overview.
- **Widgets/Cards:** Upcoming Meetings, Meetings Held, Total Members, Attendance Rate (calculated from attendance records), Last Meeting Attendance, Last Meeting Absent, Pending Member Actions.
- **Recent Admin Activity:** Audit log entries from GroupMember, Meeting, Attendance models.
- **Recent Members:** Latest 5 active group members.
- **Personal Stats:** Same as other dashboards.

### Member Dashboard
- **View:** `resources/views/dashboards/member.blade.php`
- **Controller:** `DashboardController::member()` (`DashboardController.php:145`)
- **Purpose:** Personal financial overview.
- **Widgets/Cards:** Total Saved, Social Fund Total, Active Loan Balance, Repayments Made, Amount Due (pending fines + pending contributions), Contributions This Week, Group Total Contributions, Group Total Social Fund.
- **Charts:** Personal savings trend chart (Chart.js) from confirmed contributions.
- **Loan Status:** Active loan details with progress bar, next due date, overdue status, days overdue, overdue amount.
- **Financial Status:** Contribution status, social fund status, loan outstanding, unpaid fines, last payment date.
- **Upcoming Meetings:** List of future scheduled meetings.
- **Personal Activity:** Recent contributions and repayments combined feed.
- **Guarantor Requests:** Pending loan guarantor requests awaiting response.

### Group Activity Feed (All Dashboards)
- Shared method `getGroupActivity()` (`DashboardController.php:430`) aggregates: recent contributions, recent loans, recent repayments, recent fines, recent meetings.
- Combined, sorted by time descending, limited to 15 items.

---

## 5. Module-by-Module Evidence

### 5.1 Authentication Module
- **Purpose:** User registration, login, logout, password management.
- **Implemented Features:** Login with email/password, Remember Me, role-based redirect, registration with join request creation, forgot/reset password, profile password change, profile photo upload, session management, locale preservation.
- **User Roles:** All roles.
- **Pages:** Login page, Register page, Forgot Password page, Reset Password page, Pending Membership page.
- **Forms:** Login form (email, password, remember me), Registration form (name, email, phone, sex, location, password, confirm password), Forgot password form, Reset password form, Change password form, Profile photo upload form.
- **Validation:** Email uniqueness, password complexity (8+ chars, uppercase, lowercase, digit), phone regex, password confirmation.
- **Database Tables:** `users`, `roles`, `role_user`, `group_members`, `join_requests`.
- **Controllers:** `AuthController`, `ForgotPasswordController`.
- **Models:** `User`, `Role`, `GroupMember`, `JoinRequest`.
- **Routes:** `GET/POST /login`, `GET/POST /register`, `GET/POST /forgot-password`, `GET/POST /reset-password/{token}`, `POST /logout`, `POST /profile/password`, `POST /profile/photo`.
- **Dependencies:** AuditService, NotificationService.

### 5.2 Dashboard Module
- **Purpose:** Role-specific overview pages with statistics, charts, and activity feeds.
- **Implemented Features:** Four separate dashboards (Chairperson, Treasurer, Secretary, Member), role-based redirect, cached statistics (60-second TTL), Chart.js charts, activity feeds, KPI cards, pending items lists.
- **User Roles:** All roles.
- **Pages:** `dashboards/chairperson.blade.php`, `dashboards/treasurer.blade.php`, `dashboards/secretary.blade.php`, `dashboards/member.blade.php`.
- **Database Tables:** Queries across `contributions`, `loans`, `loan_repayments`, `fines`, `meetings`, `attendance`, `group_members`, `transactions_ledger`, `audit_logs`, `loan_amortizations`.
- **Controller:** `DashboardController` with methods `redirect()`, `chairperson()`, `treasurer()`, `secretary()`, `member()`, `getGroupActivity()`, `getPersonalMemberStats()`.
- **Routes:** `GET /dashboard` (redirect), `GET /chairperson/dashboard`, `GET /treasurer/dashboard`, `GET /secretary/dashboard`, `GET /member/dashboard`.
- **Dependencies:** LedgerRepository, NotificationService.

### 5.3 Members Module
- **Purpose:** View and manage group member information.
- **Implemented Features:** Member listing with search/filter, member profile detail view (contributions, loans, fines, attendance), personal statement page, member passbook PDF export, Excel export of members list.
- **User Roles:** All roles (read), Secretary/Chairperson (create via `/secretary/users`).
- **Pages:** `members/index.blade.php`, `members/show.blade.php`, `members/statement.blade.php`, `members/passbook-pdf.blade.php`.
- **Forms:** Search form (name, email, phone), status filter.
- **Database Tables:** `users`, `group_members`, `contributions`, `loans`, `loan_repayments`, `fines`, `attendance`, `savings_goals`.
- **Controller:** `MemberController` with `index()`, `show()`, `statement()`, `exportExcel()`, `exportPassbookPdf()`.
- **Routes:** `GET /members`, `GET /members/{user}`, `GET /my-statement`, `GET /members/export/excel`, `GET /members/{user}/passbook-pdf`.
- **Relationships:** User has many Contributions, Loans, Fines, Attendances; belongs to many Groups via GroupMembers.
- **Business Rules:** Members can only view their own profile detail; Chairperson/Treasurer can view all.
- **Dependencies:** DomPDF, Maatwebsite/Excel.

### 5.4 Contributions Module
- **Purpose:** Record and manage member contributions (weekly, social fund, penalties).
- **Implemented Features:** List contributions with search/filter (by name, type, status, date range), create/edit/delete contributions, bulk contribution entry, weekly/monthly summary KPIs, CSV export, Excel export, ledger entry creation on record.
- **User Roles:** Treasurer (create/edit/delete/all view), Member (view own only).
- **Pages:** `contributions/index.blade.php`, `contributions/create.blade.php`, `contributions/show.blade.php`, `contributions/bulk.blade.php`.
- **Forms:** Create/Edit contribution form (user select, amount, type, date, notes), Bulk contribution form.
- **Validation:** Amount (required|numeric|min:1), type (required|in:weekly,social_fund,penalty), date, notes.
- **Database Tables:** `contributions` (id, group_id, user_id, amount, type, status, transaction_date, notes).
- **Controller:** `ContributionController` with `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()`, `exportCsv()`, `exportExcel()`.
- **Bulk Controller:** `BulkContributionController` with `create()`, `store()`.
- **Model:** `Contribution` — belongs to User, belongs to Group.
- **Services:** `ContributionService::recordContribution()` creates the contribution, sends notifications, fires `ContributionCreated` event. `LedgerService` records ledger entry.
- **Routes:** Full RESTful routes under `/contributions`, plus `/contributions/bulk/create`, `/contributions/bulk/store`, `/contributions/export/csv`, `/contributions/export/excel`.
- **Business Logic:** Contributions are auto-confirmed on creation. Ledger entry is recorded. The contributor and group are notified.
- **Dependencies:** ContributionService, LedgerService, AuditService, NotificationService.

### 5.5 Social Fund Module
- **Purpose:** Manage social fund contributions and disbursement requests.
- **Implemented Features:** View social fund balance and transaction history, request disbursement (amount, purpose, description, beneficiary), approve/disburse/reject workflow, balance validation (cannot disburse more than collected), CSV export.
- **User Roles:** All roles (view), Any member (request), Chairperson (approve/reject), Treasurer (disburse).
- **Pages:** `social-fund/index.blade.php`, `social-fund/disbursements/index.blade.php`, `social-fund/disbursements/create.blade.php`, `social-fund/disbursements/show.blade.php`, `social-fund/disbursements/pending.blade.php`.
- **Forms:** Disbursement request form (amount, purpose, description, beneficiary).
- **Database Tables:** `social_fund_disbursements` (id, group_id, user_id, amount, purpose, description, beneficiary, status, approved_by, approved_at, disbursed_by, disbursed_at, rejected_by, rejected_at, rejection_reason).
- **Controller:** `SocialFundController` (index/export), `SocialFundDisbursementController` (full CRUD + approve/disburse/reject).
- **Business Rules:** Disbursement amount must not exceed `total_collected - total_disbursed`. Status workflow: pending → approved → disbursed, or pending → rejected.
- **Routes:** `GET /social-fund`, `GET/POST /social-fund/disbursements/*`, `POST /social-fund/disbursements/{id}/approve`, `POST /social-fund/disbursements/{id}/disburse`, `POST /social-fund/disbursements/{id}/reject`.

### 5.6 Loans Module
- **Purpose:** Full loan lifecycle management from application to completion.
- **Implemented Features:** Loan application with amount validation against contributions, guarantor selection, loan approval workflow (pending → approved → active → completed), amortization schedule generation, repayment recording, loan aging, CSV/Excel export.
- **User Roles:** All roles (apply for loans), Chairperson (approve/reject), Treasurer (disburse/repay).
- **Pages:** `loans/index.blade.php`, `loans/create.blade.php`, `loans/show.blade.php`, `loans/edit.blade.php`, `loans/pending.blade.php`, `loans/guarantor-requests.blade.php`.
- **Forms:** Loan application form (amount, purpose, duration, guarantors), Repayment form, Approve/Reject form with reason.
- **Validation:** Amount (required|numeric|min:1|max:{calculated_max}), purpose (required|string|max:500), guarantor_ids (required|array), duration_weeks.
- **Database Tables:** `loans` (id, group_id, user_id, amount, interest_rate, total_payable, duration_weeks, purpose, status, approved_by, approved_at, disbursed_by, disbursed_at, notes), `loan_repayments`, `loan_amortizations`, `loan_guarantors`.
- **Controller:** `LoanController` — full resource + approve, reject, disburse, repay, guarantor response methods.
- **Model:** `Loan` — belongs to User, Group, approvedBy, disbursedBy; has many Repayments, Schedules, Guarantors.
- **Services:** `LoanService` handles the full business logic:
  - `applyForLoan()`: Validates contribution-based limit, 4-week eligibility period, active membership status. Creates loan with pending status.
  - `approveLoan()`: Validates all guarantors approved. Updates status, generates amortization schedule, sends notifications.
  - `disburseLoan()`: Changes status to active, records ledger entry.
  - `rejectLoan()`: Updates status, notifies.
  - `processRepayment()`: Records repayment, updates ledger, checks if fully paid, updates amortization statuses.
- **Amortization Schedule:** Generated on approval — equal weekly installments (total_payable / duration_weeks), split into principal and interest components.
- **Routes:** `resource('loans', LoanController::class)` plus `/loans/{loan}/approve`, `/loans/{loan}/reject`, `/loans/{loan}/disburse`, `/loans/{loan}/repay`, `/loans/pending/all`, `/guarantor-requests`, `/loans/{loan}/guarantors/{guarantor}/respond`.
- **Business Rules:**
  - Loan amount cannot exceed `total_confirmed_weekly_contributions - active_loan_principal` (contribution-based lending limit).
  - Must be active member for 4 weeks before applying.
  - Cannot have multiple active loans simultaneously.
  - Guarantors must all approve before chairperson can approve.
  - Interest rate from group settings (default 10%).
  - Amortization schedule auto-generated on approval.
- **Dependencies:** LoanService, LedgerService, AuditService, NotificationService, Maatwebsite/Excel.

### 5.7 Repayments Module
- **Purpose:** Track and record loan repayments.
- **Implemented Features:** Repayment listing (own/all), select loan for repayment, repayment recording, CSV/Excel export.
- **User Roles:** Treasurer (record for any member), Member (view own).
- **Pages:** `repayments/index.blade.php`, `repayments/create.blade.php`, `repayments/select-loan.blade.php`.
- **Forms:** Repayment form (amount, notes) with remaining balance display.
- **Database Tables:** `loan_repayments` (id, loan_id, amount, payment_date, notes, recorded_by).
- **Controller:** `RepaymentController` with `index()`, `exportCsv()`, `exportExcel()`, `selectLoan()`.
- **Routes:** `GET /repayments`, `GET /repayments/select-loan`, `GET /repayments/export/csv`, `GET /repayments/export/excel`.
- **Business Logic:** Repayment is recorded via `LoanService::processRepayment()`. If total repayments >= total_payable, loan status becomes 'completed'. Amortization schedule is updated.

### 5.8 Meetings Module
- **Purpose:** Schedule and manage group meetings with full attendance tracking.
- **Implemented Features:** Create/edit/delete meetings, agenda items management (CRUD with ordering), action tasks (assign, update status, remove), QR code check-in, manual attendance marking, meeting minutes, meeting PDF export, meeting statistics.
- **User Roles:** Secretary/Chairperson (create/edit/delete), All (view, check-in).
- **Pages:** `meetings/index.blade.php`, `meetings/create.blade.php`, `meetings/show.blade.php`.
- **Forms:** Meeting form (title, date, location, notes, agenda items), Attendance form (per-member status: present/absent/excused), Minutes form, Agenda item form (title, description, duration), Action task form (title, assigned_to, description, due_date).
- **Database Tables:** `meetings` (id, group_id, title, meeting_date, location, created_by, status, notes, minutes), `attendance`, `meeting_agenda_items`, `meeting_action_tasks`, `meeting_checkin_tokens`.
- **Controller:** `MeetingController` — full resource + checkIn, markAttendance, saveMinutes, exportPdf, addAgendaItem, updateAgendaItem, removeAgendaItem, addActionTask, updateActionTask, removeActionTask.
- **QR Check-in:** Generates a unique token (64-char random string) per meeting via `MeetingCheckinToken`. QR code URL: `/meeting-checkin/{token}`. Token expires after 24 hours. `MeetingCheckinController::show()` handles the check-in without requiring initial login.
- **Agenda Items:** Ordered list with title, description, duration, status (pending/discussed/skipped).
- **Action Tasks:** Assigned to specific members with status tracking (pending/in_progress/completed/cancelled).
- **Routes:** Full resource routes plus attendance, minutes, agenda, tasks, check-in, PDF export routes.
- **Dependencies:** AuditService, NotificationService, DomPDF, Simple-Qrcode.

### 5.9 Attendance Module
- **Purpose:** Record and track meeting attendance.
- **Implemented Features:** Manual attendance marking (present/absent/excused), self check-in (QR code or button), attendance records per meeting, attendance scope for querying present members.
- **User Roles:** Secretary/Chairperson (mark attendance), Member (self check-in).
- **Database Tables:** `attendance` (id, meeting_id, user_id, status, checked_in_at).
- **Model:** `Attendance` — belongs to Meeting, belongs to User; scope `present` for filtering.
- **Business Logic:** Absent members receive a notification. Check-in creates or updates attendance record with `checked_in_at` timestamp.

### 5.10 Notifications Module
- **Purpose:** In-app and email notification system with user preferences.
- **Implemented Features:** Create/delete notifications, mark as read (individual/all), unread count endpoint, dropdown endpoint (last 8 notifications), user notification preferences (per-type email/in-app toggles), wildcard preference fallback.
- **User Roles:** All roles.
- **Pages:** `notifications/index.blade.php`.
- **Database Tables:** `notifications` (id, user_id, type, title, message, status, reference_type, reference_id, read_at), `user_notification_preferences`.
- **Controller:** `NotificationController` with `index()`, `markAsRead()`, `markAllAsRead()`, `destroy()`, `unreadCount()`, `dropdown()`, `updatePreferences()`.
- **Service:** `NotificationService` with `notifyUser()`, `notifyGroup()`, `notifyGroupRole()`, `markAsRead()`, `markAllAsRead()`, `getUserNotifications()`, `getUnreadCount()`.
- **Notification Types:** info, success, warning, error (defined in `NotificationType` enum).
- **Preference System:** `UserNotificationPreference::wantsInApp()` and `wantsEmail()` check per-type or wildcard preferences.
- **Email:** `NotificationMail` mailable class sends formatted email notifications.
- **Routes:** `GET /notifications`, `POST /notifications/{notification}/read`, `POST /notifications/read-all`, `DELETE /notifications/{notification}`, `GET /notifications/unread-count`, `GET /notifications/dropdown`, `POST /notifications/preferences`.

### 5.11 Reports Module
- **Purpose:** Generate and export financial and operational reports.
- **Implemented Features:** Group statement (PDF/CSV/HTML), member statement (PDF/CSV), loan report (PDF/CSV/HTML), overdue repayments (view/CSV), fines report (view/CSV), attendance report (view/CSV), loan aging analysis (view/CSV), profit/loss statement, financial statement, member passbook.
- **User Roles:** Treasurer, Chairperson, Secretary.
- **Pages:** `reports/index.blade.php`, `reports/group-statement.blade.php`, `reports/member-statement.blade.php`, `reports/loan-report.blade.php`, `reports/overdue-repayments.blade.php`, `reports/fines-report.blade.php`, `reports/attendance-report.blade.php`, `reports/loan-aging.blade.php`, `reports/profit-loss.blade.php`, `reports/financial-statement.blade.php`, `reports/member-passbook.blade.php`, `reports/group-statement-html.blade.php`, `reports/loan-report-html.blade.php`.
- **Controller:** `ReportController` with methods for each report type, CSV exports, and HTML views.
- **Routes:** Grouped under `/reports` with date range filtering.
- **Business Logic:** Reports aggregate data from contributions, loans, repayments, fines, attendance, ledger entries, and members. Date range filtering available on most reports. Loan aging buckets: current, 30-day, 60-day, 90-day.

### 5.12 Profile Module
- **Purpose:** User profile viewing and management.
- **Implemented Features:** View profile, change password, upload/change profile photo (with old photo deletion), view initial avatar.
- **User Roles:** All roles.
- **Pages:** `profile/show.blade.php`.
- **Forms:** Password change form (current password, new password, confirm), photo upload form.
- **Validation:** Current password must be valid, new password must meet complexity requirements, photo must be image (jpeg,png,jpg,gif,webp) max 2MB.
- **Routes:** `GET /profile`, `POST /profile/password`, `POST /profile/photo`.

### 5.13 Settings Module
- **Purpose:** System configuration management.
- **Implemented Features:** View grouped settings, update settings with validation, cached settings via `Setting::get()`.
- **User Roles:** Chairperson (view/update).
- **Pages:** `admin/settings/index.blade.php` (referenced in sidebar).
- **Controller:** `SettingsController` with `index()` and `update()`.
- **Model:** `Setting` — key-value store with group and label, cached using `Cache::rememberForever()`.
- **Routes:** `GET /admin/settings`, `POST /admin/settings`.

### 5.14 Chat Module (Group Chat)
- **Purpose:** Real-time group communication.
- **Implemented Features:** Send/receive messages, typing indicator, emoji reactions, message replies, file attachments (images/documents), polling-based new message fetch, member list.
- **User Roles:** All roles.
- **Pages:** `chat/index.blade.php`.
- **Forms:** Message input (text + file attachment), reply-to selection, reaction picker.
- **Database Tables:** `chat_messages` (id, group_id, user_id, reply_to_id, message, attachment_path, attachment_type, attachment_name), `chat_message_reactions`.
- **Controller:** `ChatController` with `index()`, `store()`, `typing()`, `fetch()`, `react()`.
- **Routes:** `GET /chat`, `POST /chat`, `POST /chat/typing`, `GET /chat/fetch`, `POST /chat/{message}/react`.
- **Business Logic:** Messages stored with optional attachment (5MB max). Typing indicator stored in cache (5-second expiry). Reactions toggle (add/remove). Replies reference parent message.

### 5.15 Personal Chat Module (Inbox)
- **Purpose:** Private one-on-one messaging between group members.
- **Implemented Features:** Inbox listing with unread counts, conversation view, message sending with attachments, conversation creation between any two members, member search, read receipts, auto-mark-as-read.
- **User Roles:** All roles.
- **Pages:** `personal-chat/inbox.blade.php`, `personal-chat/show.blade.php`.
- **Database Tables:** `conversations` (id, user_one_id, user_two_id, last_message_id, last_message_at), `personal_messages` (id, conversation_id, user_id, message, attachment_path, attachment_type, attachment_name, is_read, read_at).
- **Controller:** `PersonalChatController` with `inbox()`, `show()`, `store()`, `fetch()`, `startWith()`, `members()`.
- **Model:** `Conversation` — `findOrCreateBetween()` ensures unique conversations ordered by user IDs. `unreadCount()` counts unread messages from the other party.
- **Routes:** `GET /inbox`, `GET /inbox/{conversationId}`, `POST /inbox/{conversationId}`, `GET /inbox/{conversationId}/fetch`, `GET /chat/start/{otherUserId}`, `GET /inbox/members/search`.

### 5.16 Notices Module
- **Purpose:** Group notice board for announcements.
- **Implemented Features:** Create/edit/delete notices with publish/draft workflow, priority levels (normal/important/urgent), published notices visible to all, drafts only visible to author, notification on publish.
- **User Roles:** Secretary/Chairperson (create/edit/delete), All (view published).
- **Pages:** `notices/index.blade.php`, `notices/create.blade.php`, `notices/edit.blade.php`, `notices/show.blade.php`.
- **Forms:** Notice form (title, content, priority, publish checkbox).
- **Database Tables:** `notices` (id, group_id, user_id, title, content, priority, published_at).
- **Controller:** `NoticeController` with full CRUD.
- **Business Logic:** Members only see published notices. Publishing triggers notifications to all active members.

### 5.17 Fines Module
- **Purpose:** Manage fines for late contributions, missed meetings, and late loan payments.
- **Implemented Features:** List fines with search/filter, issue fines, mark as paid, Excel export, KPIs (total outstanding, fines this month, unpaid count, members with fines).
- **User Roles:** Treasurer (issue/mark paid), All (view).
- **Pages:** `fines/index.blade.php`.
- **Forms:** Issue fine form (user, type, amount, reason).
- **Database Tables:** `fines` (id, group_id, user_id, type, amount, status, reason, paid_at).
- **Controller:** `FineController` with `index()`, `store()`, `markAsPaid()`, `exportExcel()`.
- **Types:** late_contribution, missed_meeting, late_loan.
- **Business Rules:** Fines create ledger entries. Payment triggers notifications to user, treasurer, and chairperson.

### 5.18 Dividends Module
- **Purpose:** Calculate and distribute profit dividends to members.
- **Implemented Features:** View distribution history, calculate dividends (30% of group balance), distribute dividends proportionally based on contributions, per-member totals.
- **User Roles:** Treasurer (all operations).
- **Pages:** `dividends/index.blade.php`, `dividends/results.blade.php`.
- **Controller:** `DividendController` with `index()`, `calculate()`, `distribute()`.
- **Business Logic:** Available distribution = 30% of group ledger balance. Each member's share = (member's confirmed contributions / total group contributions) × profit share. Distribution creates ledger entries.

### 5.19 Savings Goals Module
- **Purpose:** Personal savings target tracking.
- **Implemented Features:** Create/edit/delete savings goals, automatic sync from contributions, auto-completion when target reached, progress tracking.
- **User Roles:** All roles (personal goals), Chairperson (view all).
- **Pages:** `savings-goals/index.blade.php`, `savings-goals/create.blade.php`, `savings-goals/edit.blade.php`.
- **Forms:** Goal form (name, target_amount, deadline, current_amount, status).
- **Database Tables:** `savings_goals` (id, group_id, user_id, name, target_amount, current_amount, deadline, status).
- **Controller:** `SavingsGoalController` with `index()`, `create()`, `store()`, `edit()`, `update()`, `destroy()`.
- **Business Logic:** `syncGoalFromContributions()` fetches total confirmed contributions and updates `current_amount`. Auto-completes goal when target is met.

### 5.20 Withdrawals Module
- **Purpose:** Member withdrawal from the group.
- **Implemented Features:** View withdrawal balance, request withdrawal, approval workflow, ledger entry on approval, membership deactivation.
- **User Roles:** Member (request), Chairperson (approve/reject).
- **Pages:** `withdrawals/index.blade.php`, `withdrawals/requests.blade.php`.
- **Controller:** `WithdrawalController` (balance display), `WithdrawalRequestController` (request/approve/reject).
- **Database Tables:** `withdrawal_requests` (id, group_id, user_id, amount, status, notes, approved_by, approved_at, rejected_by, rejected_at, rejection_reason).
- **Business Rules:** Net payable = savings - (loans + unpaid fines + social fund). Only active members can request. Cannot have duplicate pending requests. Approval deactivates membership and records ledger entry.

### 5.21 Join Requests Module
- **Purpose:** Manage new member onboarding.
- **Implemented Features:** Automatic join request on registration, view pending/approved/rejected requests, approve (activate membership), reject (with reason), confirm payment (registration fee), self-submitted payment, pending membership page.
- **User Roles:** Chairperson (approve/reject/confirm payment), Member (self-submit payment, view pending status).
- **Pages:** `admin/join-requests/index.blade.php`, `admin/join-requests/show.blade.php`, `auth/pending.blade.php`.
- **Database Tables:** `join_requests` (id, user_id, group_id, status, registration_fee, backpay_amount, total_amount, notes, payment_id, approved_by, rejected_by, rejection_reason, approved_at, rejected_at).
- **Controller:** `JoinRequestController` with `index()`, `show()`, `approve()`, `confirmPayment()`, `submitPayment()`, `reject()`, `pendingPage()`.
- **Business Logic:** Registration fee from group settings. Approval activates group membership. Payment can be submitted by user or confirmed by chairperson. Full payment activates membership immediately.

### 5.22 Audit Module
- **Purpose:** System-wide activity logging.
- **Implemented Features:** Automatic audit logging for all business operations, filterable listing (by action type, model type, date range), detail view, CSV export.
- **User Roles:** Chairperson (view/export).
- **Pages:** `audit/index.blade.php`, `audit/show.blade.php`.
- **Database Tables:** `audit_logs` (id, user_id, action_type, model_type, model_id, description, old_values, new_values, ip_address, user_agent).
- **Controller:** `AuditController` with `index()`, `show()`, `exportCsv()`.
- **Service:** `AuditService::log()` captures action type, model type/id, description, old/new values, IP, user agent.
- **Routes:** `GET /audit-logs`, `GET /audit-logs/{auditLog}`, `GET /audit-logs/export/csv`.

### 5.23 Ledger Module
- **Purpose:** Double-entry style transaction ledger for all financial movements.
- **Implemented Features:** View all transactions (in/out), running balance tracking, CSV export, type-based categorization.
- **User Roles:** Treasurer (view/export).
- **Database Tables:** `transactions_ledger` (id, group_id, user_id, type, direction, amount, balance_before, balance_after, reference_type, reference_id, description).
- **Controller:** `LedgerController` with `index()`, `exportCsv()`.
- **Service:** `LedgerService` — records all financial movements: contributions (IN), loan disbursements (OUT), repayments (IN), fines (IN), withdrawals (OUT), dividends (OUT), and reversals. Each entry calculates balance_before and balance_after. Prevents negative balance.
- **Repository:** `LedgerRepository::getGroupBalance()` returns the latest balance_after for the group.

### 5.24 Lipa Namba Module
- **Purpose:** M-Pesa payment reference management.
- **Implemented Features:** View payment records, create new Lipa Namba records, delete records.
- **User Roles:** Treasurer (create/delete), All (view).
- **Pages:** `lipa-namba/index.blade.php`, `lipa-namba/create.blade.php`.
- **Database Tables:** `lipa_namba_payments` (id, group_id, user_id, amount, reference, phone, notes, paid_at).
- **Controller:** `LipaNambaController` with `index()`, `create()`, `store()`, `destroy()`.

### 5.25 Group Rules Module
- **Purpose:** Display and manage group rules.
- **Implemented Features:** View rules (all roles), edit rules (chairperson only).
- **Controller:** `GroupRuleController` with `index()`, `edit()`, `update()`.
- **Routes:** `GET /admin/groups/rules` (all), `GET /admin/groups/rules/edit` (chairperson), `POST /admin/groups` (chairperson).

### 5.26 User Management Module
- **Purpose:** Admin management of user accounts.
- **Implemented Features:** CRUD operations on users, CSV export, role assignment.
- **User Roles:** Chairperson (admin), Secretary (create users).
- **Controller:** `UserController` — full resource plus `exportCsv()`.
- **Routes:** `resource('admin/users', UserController::class)`, `GET /admin/users/export/csv`, `GET /secretary/users/create`, `POST /secretary/users`.

---

## 6. CRUD Operations

### Contributions
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Treasurer | Via form or bulk entry. Ledger entry created. |
| Read | Treasurer (all), Member (own) | Searchable, filterable, paginated. |
| Update | Treasurer | Updates amount, type, notes. Notifications sent. |
| Delete | Treasurer | Reverses ledger entry. Notifications sent. |

### Loans
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | All (apply) | Validated against contribution limit. |
| Read | Treasurer (all), Member (own) | Searchable, filterable by status. |
| Update | Applicant (pending only) | Limited to amount and purpose. |
| Delete | Any authorized | Reverses ledger entry. |

### Meetings
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Secretary, Chairperson | With agenda items. Notifications sent. |
| Read | All | Includes attendance, agenda, tasks. |
| Update | Secretary, Chairperson | Status changes trigger notifications. |
| Delete | Secretary, Chairperson | Notifications sent. |

### Notices
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Secretary, Chairperson | Can save as draft or publish. |
| Read | All (published), Author (drafts) | Members see only published notices. |
| Update | Secretary, Chairperson | Publishing triggers notifications. |
| Delete | Secretary, Chairperson | Notifications sent. |

### Fines
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Treasurer | Creates ledger entry. Notifications sent. |
| Read | Treasurer (all), Member (own) | Searchable by name, filterable by status. |
| Update | N/A | No edit; only mark as paid. |
| Delete | N/A | No delete implemented. |

### Savings Goals
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | All | Synced with contribution totals. |
| Read | Chairperson (all), Others (own) | Filterable by status. |
| Update | Owner, Chairperson | Auto-completes when target met. |
| Delete | Owner, Chairperson | Audit logged. |

### Notices
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Secretary, Chairperson | Publish or save as draft. |
| Read | All | Members see published only. |
| Update | Secretary, Chairperson | Can publish/unpublish. |
| Delete | Secretary, Chairperson | Notifications sent. |

### Withdrawal Requests
| Operation | Who Can Perform | Notes |
|---|---|---|
| Create | Member | Validates net payable, no duplicates. |
| Read | Chairperson (all), Member (own) | Paginated listing. |
| Update | N/A | Only approve/reject workflow. |
| Delete | N/A | No delete. |

---

## 7. Database Implementation

### Tables and Migrations

**`users`** — Core user accounts.
- Columns: `id` (bigint PK), `name` (string), `email` (string unique), `email_verified_at` (timestamp nullable), `password` (string), `remember_token` (string nullable), `phone` (string nullable), `sex` (string nullable), `location` (string nullable), `profile_photo` (string nullable), `is_active` (boolean default true), `timestamps`.

**`roles`** — Role definitions.
- Columns: `id` (bigint PK), `name` (string), `description` (string nullable), `timestamps`.

**`role_user`** — User-role pivot table.
- Columns: `user_id` (bigint FK→users), `role_id` (bigint FK→roles), `timestamps`.

**`groups`** — VICOBA group information.
- Columns: `id` (bigint PK), `name` (string), `description` (text nullable), `contribution_minimum` (decimal 12,2 default 10000), `social_fund_amount` (decimal 12,2 default 2000), `interest_rate` (decimal 5,2 default 10), `registration_fee` (decimal 12,2 default 100000), `max_members` (integer default 30), `rules` (text nullable), `start_date` (date nullable), `status` (enum active/inactive default active), `timestamps`.

**`group_members`** — Group membership pivot.
- Columns: `id` (bigint PK), `user_id` (bigint FK→users), `group_id` (bigint FK→groups), `status` (enum active/pending/inactive), `role_id` (bigint FK→roles nullable), `joined_at` (timestamp nullable), `activated_at` (timestamp nullable), `timestamps`.

**`contributions`** — Member contributions.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `amount` (decimal 12,2), `type` (enum weekly/social_fund/penalty), `status` (string), `transaction_date` (date), `notes` (string nullable), `timestamps`.

**`loans`** — Loan records.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `amount` (decimal 12,2), `interest_rate` (decimal 5,2), `total_payable` (decimal 12,2), `duration_weeks` (integer), `purpose` (string), `status` (enum pending/approved/active/completed/rejected), `approved_by` (bigint FK→users nullable), `approved_at` (timestamp nullable), `disbursed_by` (bigint FK→users nullable), `disbursed_at` (timestamp nullable), `notes` (text nullable), `timestamps`.

**`loan_repayments`** — Repayment records.
- Columns: `id` (bigint PK), `loan_id` (bigint FK→loans), `amount` (decimal 12,2), `payment_date` (date), `notes` (string nullable), `recorded_by` (bigint FK→users nullable), `timestamps`.

**`loan_amortizations`** — Amortization schedules.
- Columns: `id` (bigint PK), `loan_id` (bigint FK→loans), `installment_number` (integer), `amount` (decimal 12,2), `principal` (decimal 12,2), `interest` (decimal 12,2), `paid_amount` (decimal 12,2), `due_date` (date), `status` (enum pending/paid/partial/late), `timestamps`.

**`loan_guarantors`** — Loan guarantor records.
- Columns: `id` (bigint PK), `loan_id` (bigint FK→loans), `user_id` (bigint FK→users), `guaranteed_amount` (decimal 12,2), `status` (string), `responded_at` (timestamp nullable), `timestamps`.

**`meetings`** — Meeting records.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `title` (string), `meeting_date` (date), `location` (string nullable), `created_by` (bigint FK→users), `status` (enum scheduled/completed/cancelled), `notes` (text nullable), `minutes` (text nullable), `timestamps`.

**`attendance`** — Meeting attendance.
- Columns: `id` (bigint PK), `meeting_id` (bigint FK→meetings), `user_id` (bigint FK→users), `status` (enum present/absent/excused), `checked_in_at` (timestamp nullable), `timestamps`.

**`fines`** — Fine records.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `type` (string), `amount` (decimal 12,2), `status` (string), `reason` (string nullable), `paid_at` (timestamp nullable), `timestamps`.

**`transactions_ledger`** — Financial transaction ledger.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users nullable), `type` (string), `direction` (string), `amount` (decimal 12,2), `balance_before` (decimal 12,2), `balance_after` (decimal 12,2), `reference_type` (string nullable), `reference_id` (bigint nullable), `description` (string nullable), `timestamps`.

**`notifications`** — In-app notifications.
- Columns: `id` (bigint PK), `user_id` (bigint FK→users), `type` (string), `title` (string), `message` (text), `status` (string), `reference_type` (string nullable), `reference_id` (bigint nullable), `read_at` (timestamp nullable), `timestamps`.

**`audit_logs`** — Activity audit trail.
- Columns: `id` (bigint PK), `user_id` (bigint FK→users nullable), `action_type` (string), `model_type` (string), `model_id` (bigint nullable), `description` (string), `old_values` (json nullable), `new_values` (json nullable), `ip_address` (string nullable), `user_agent` (string nullable), `timestamps`.

**`chat_messages`** — Group chat messages.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `reply_to_id` (bigint FK→chat_messages nullable), `message` (text), `attachment_path` (string nullable), `attachment_type` (string nullable), `attachment_name` (string nullable), `timestamps`.

**`chat_message_reactions`** — Chat reactions.
- Columns: `id` (bigint PK), `chat_message_id` (bigint FK→chat_messages), `user_id` (bigint FK→users), `reaction` (string), `timestamps`.

**`conversations`** — Personal chat conversations.
- Columns: `id` (bigint PK), `user_one_id` (bigint FK→users), `user_two_id` (bigint FK→users), `last_message_id` (bigint FK→personal_messages nullable), `last_message_at` (timestamp nullable), `timestamps`.

**`personal_messages`** — Personal chat messages.
- Columns: `id` (bigint PK), `conversation_id` (bigint FK→conversations), `user_id` (bigint FK→users), `message` (text), `attachment_path` (string nullable), `attachment_type` (string nullable), `attachment_name` (string nullable), `is_read` (boolean default false), `read_at` (timestamp nullable), `timestamps`.

**`notices`** — Group notices.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `title` (string), `content` (text), `priority` (string), `published_at` (timestamp nullable), `timestamps`.

**`savings_goals`** — Personal savings targets.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `name` (string), `target_amount` (decimal 12,2), `current_amount` (decimal 12,2 default 0), `deadline` (date nullable), `status` (string default active), `timestamps`.

**`social_fund_disbursements`** — Social fund disbursement requests.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `amount` (decimal 12,2), `purpose` (string), `description` (text), `beneficiary` (string nullable), `status` (enum pending/approved/disbursed/rejected), `approved_by` (bigint FK→users nullable), `approved_at` (timestamp nullable), `disbursed_by` (bigint FK→users nullable), `disbursed_at` (timestamp nullable), `rejected_by` (bigint FK→users nullable), `rejected_at` (timestamp nullable), `rejection_reason` (string nullable), `timestamps`.

**`join_requests`** — New member join requests.
- Columns: `id` (bigint PK), `user_id` (bigint FK→users), `group_id` (bigint FK→groups), `status` (string), `registration_fee` (decimal 12,2), `backpay_amount` (decimal 12,2), `total_amount` (decimal 12,2), `notes` (string nullable), `payment_id` (bigint FK→lipa_namba_payments nullable), `approved_by` (bigint FK→users nullable), `rejected_by` (bigint FK→users nullable), `rejection_reason` (string nullable), `approved_at` (timestamp nullable), `rejected_at` (timestamp nullable), `timestamps`.

**`withdrawal_requests`** — Withdrawal requests.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups), `user_id` (bigint FK→users), `amount` (decimal 12,2), `status` (string), `notes` (string nullable), `approved_by` (bigint FK→users nullable), `approved_at` (timestamp nullable), `rejected_by` (bigint FK→users nullable), `rejected_at` (timestamp nullable), `rejection_reason` (string nullable), `timestamps`.

**`settings`** — System settings.
- Columns: `id` (bigint PK), `key` (string unique), `value` (string nullable), `group` (string), `label` (string), `type` (string), `timestamps`.

**`user_notification_preferences`** — Per-user notification preferences.
- Columns: `id` (bigint PK), `user_id` (bigint FK→users), `notification_type` (string), `email` (boolean), `in_app` (boolean), `timestamps`.

**`meeting_agenda_items`** — Meeting agenda items.
- Columns: `id` (bigint PK), `meeting_id` (bigint FK→meetings), `title` (string), `description` (text nullable), `order` (integer), `duration_minutes` (integer nullable), `status` (string default pending), `timestamps`.

**`meeting_action_tasks`** — Meeting action items.
- Columns: `id` (bigint PK), `meeting_id` (bigint FK→meetings), `assigned_to` (bigint FK→users), `title` (string), `description` (text nullable), `due_date` (date nullable), `status` (string default pending), `timestamps`.

**`meeting_checkin_tokens`** — QR check-in tokens.
- Columns: `id` (bigint PK), `meeting_id` (bigint FK→meetings), `token` (string), `expires_at` (timestamp), `used` (boolean default false), `timestamps`.

**`lipa_namba_payments`** — M-Pesa payment records.
- Columns: `id` (bigint PK), `group_id` (bigint FK→groups nullable), `user_id` (bigint FK→users), `amount` (decimal 12,2), `reference` (string nullable), `phone` (string nullable), `notes` (text nullable), `paid_at` (timestamp), `timestamps`.

**Index Migrations:**
- `2026_07_03_000004_add_audit_ledger_indexes` — Adds indexes on audit_logs and transactions_ledger for query performance.

---

## 8. Business Logic

### Contribution Rules
- Contributions are recorded as `confirmed` immediately upon creation (no approval workflow).
- Types: `weekly` (main savings), `social_fund`, `penalty`.
- Ledger entry is created for each contribution (direction: IN).
- Weekly/monthly summaries calculated for dashboard KPIs.
- Members can view only their own contributions; treasurers see all.
- Bulk contribution entry allows recording contributions for multiple members at once.

### Social Fund Rules
- Social fund contributions are tracked as `social_fund` type in contributions table.
- Disbursement requests require amount, purpose, and description.
- Approval checks that disbursement amount does not exceed `total collected - total disbursed`.
- Workflow: pending → approved → disbursed, or pending → rejected (with reason).

### Loan Approval
- **Eligibility:** Must be active member for 4+ weeks, must not have existing active loan.
- **Amount Limit:** Cannot exceed `total confirmed weekly contributions - active loan principal` (contribution-based lending).
- **Guarantor System:** Borrower selects guarantors from active members. All guarantors must approve before chairperson can approve.
- **Approval:** Chairperson approves after guarantor validation. Generates amortization schedule.
- **Disbursement:** Treasurer marks loan as disbursed (status: active). Ledger entry created.
- **Completion:** When total repayments ≥ total_payable, loan status becomes 'completed'.

### Interest Calculation
- Interest rate is configured at group level (default 10%).
- `total_payable = amount + (amount × interest_rate / 100)`.
- Interest is spread equally across all installments.

### Repayment Calculation
- Repayment amount validated against remaining balance.
- `remaining = total_payable - sum(repayments)`.
- Amortization schedule updated after each repayment:
  - Installments filled sequentially.
  - Status: paid (fully covered), partial (partially covered), pending (not yet covered), late (past due date and not paid).
- Loan auto-completes when fully paid.

### Meeting Scheduling
- Meetings created with title, date, location, optional agenda items.
- Notifications sent to all active group members on creation.
- Status changes (scheduled → completed/cancelled) trigger notifications.
- Meeting minutes can be saved separately.
- Meeting PDF export available (DomPDF).

### Attendance
- Manual marking by secretary/chairperson with per-member status (present/absent/excused).
- Self check-in via QR code or button on meeting detail page.
- QR check-in uses token-based URL accessible without initial auth (user redirected to login first).
- Absent members receive warning notifications.
- Attendance rate calculated as percentage of present records across all completed meetings.

### Role Permissions
- Detailed in Section 3. Enforced at both route level (middleware) and controller level (authorization checks).
- Navigation rendering in sidebar respects role permissions.

### Notification Triggers
- **Contribution recorded:** Notifies contributor + group (for weekly type).
- **Loan applied:** Notifies guarantors + chairperson + treasurer.
- **Loan approved/rejected:** Notifies borrower + treasurer + group.
- **Loan disbursed:** Notifies borrower + group.
- **Repayment recorded:** Notifies borrower + chairperson + treasurer.
- **Loan completed:** Notifies borrower + chairperson + group.
- **Fine applied:** Notifies fined member + group.
- **Fine paid:** Notifies member + treasurer + chairperson + group.
- **Meeting created/updated/deleted:** Notifies all active members.
- **Meeting minutes saved:** Notifies all active members.
- **Notice published:** Notifies all active members.
- **Social fund request/approved/rejected:** Notifies requester + chairperson + treasurer + group.
- **Withdrawal requested/approved/rejected:** Notifies requester + chairperson + treasurer + group.
- **Savings goal completed/cancelled:** Notifies member + group.
- **Guarantor request/response:** Notifies guarantors + borrower + chairperson.
- **Join request/payment:** Notifies applicant + chairperson + treasurer.
- **Password changed/profile updated:** Notifies user.

### Report Calculations
- **Group Statement:** Aggregates ledger entries by date range, calculates total IN/OUT, running balance.
- **Member Statement:** Aggregates contributions, loans, repayments by member within date range.
- **Loan Report:** Lists all loans with totals, repayment sums, outstanding balances.
- **Fines Report:** Filters by status, calculates total pending/paid.
- **Attendance Report:** Per-member attendance statistics across meetings in date range.
- **Loan Aging:** Categorizes active loans by overdue days into buckets (current, 30, 60, 90+).
- **Profit/Loss:** Income from contributions vs. expenses from ledger OUT entries.
- **Financial Statement:** Total savings, social fund, fines, penalties, outstanding loans, cash in hand, total assets.
- **Dividend Distribution:** 30% of group balance, proportional to member contributions.

---

## 9. User Interface Implementation

### Layout
- **Main Layout:** `resources/views/layouts/app.blade.php` — HTML5 with Alpine.js for interactivity, Tailwind CSS for styling, Chart.js for charts.
- **Sidebar:** `resources/views/layouts/sidebar.blade.php` — Role-dynamic navigation with collapsible sections, SVG icons, role badge, user name.
- **Navbar:** `resources/views/layouts/navbar.blade.php` — Top navigation with sidebar toggle, dark mode toggle, notifications dropdown, user menu.
- **Guest Layout:** `resources/views/layouts/guest.blade.php` — For unauthenticated pages (login, register, etc.).

### Design System
- **Colors:** Primary (blue-based), Accent (teal), Success (green), Warning (amber), Danger (red). Dark mode variants for all.
- **Typography:** Inter font family (Google Fonts).
- **Responsive:** Mobile-first approach. Sidebar collapses to off-canvas on mobile (Alpine.js `sidebarOpen` state). Content area adjusts with `lg:pl-64`.
- **Dark Mode:** Full dark mode support via `dark:` Tailwind variants. Toggle persisted in localStorage.

### Components
Reusable Blade components in `resources/views/components/`:
- `alert-banner.blade.php` — Flash message display.
- `confirm-dialog.blade.php` — Confirmation modal.
- `data-table.blade.php` — Standardized table wrapper.
- `empty-state.blade.php` — Empty state placeholder.
- `error-state.blade.php` — Error state display.
- `form-card.blade.php` — Form wrapper card.
- `form-section.blade.php` — Form section grouping.
- `input-field.blade.php` — Styled input with label/error.
- `kpi-card.blade.php` — KPI metric card with icon.
- `member-financial-snapshot.blade.php` — Member financial summary.
- `money-display.blade.php` — Currency formatted display.
- `page-header.blade.php` — Page header with title and actions.
- `progress-bar.blade.php` — Progress bar component.
- `searchable-select.blade.php` — Search-enabled select dropdown.
- `section-block.blade.php` — Content section wrapper.
- `select-field.blade.php` — Styled select input.
- `sidebar-section.blade.php` — Collapsible sidebar section.
- `skeleton-card.blade.php` — Loading skeleton for cards.
- `skeleton-table.blade.php` — Loading skeleton for tables.
- `status-badge.blade.php` — Status indicator badge.
- `activity-feed.blade.php` — Activity feed list.

### Forms
- All forms use server-side validation with error display.
- Loading states: Submit buttons show spinner and "Processing..." text on form submission (JavaScript in app layout).
- Password visibility toggle on password fields.
- CSRF protection on all forms.

### Tables
- Paginated with Laravel's `->paginate(15)`.
- Search and filter inputs above tables.
- Consistent styling with alternating row colors and hover states.
- Action buttons (view, edit, delete) in table rows.

### Alerts
- Success/error flash messages displayed as fixed toast notifications (top-right).
- Auto-dismiss after 5 seconds with hover to pause.
- Manual dismiss via X button.
- Color-coded: green for success, red for error.

### Charts
- Chart.js 4.x for line charts and bar charts.
- Dashboard balance trend chart.
- Member savings trend chart.

### Professional Design Choices
- Consistent spacing and typography.
- Card-based layouts for dashboard widgets.
- Badge-based status indicators.
- SVG icons throughout (no icon font dependency).
- Gradient brand logo in sidebar.

---

## 10. Reporting Features

### Financial Reports
- **Group Statement:** PDF download and CSV export of all ledger transactions within date range. Shows date, type, description, amount, direction, running balance.
- **Profit/Loss:** HTML view showing income, expenses, loans given, dividends distributed, net income.
- **Financial Statement:** HTML view showing total savings, social fund, fines, penalties, outstanding loans, cash in hand, total assets, member count.

### Contribution Reports
- **Member Statement:** PDF and CSV export of individual contribution history with totals.
- **Contribution listing:** Filterable by type, status, date range; exportable to CSV and Excel.

### Loan Reports
- **Loan Report:** PDF and CSV export listing all loans with amounts, repayments, balances.
- **Overdue Repayments:** Filtered list of loans with overdue installments.
- **Loan Aging:** Categorizes active loans by overdue days (current, 30, 60, 90+).

### Attendance Reports
- Per-member attendance statistics across meetings in a date range.
- CSV export with present/late/absent counts and attendance rate.

### Fines Reports
- Fines listing with status filter, totals for pending/paid/all.
- CSV export.

### Member Reports
- Member passbook: Comprehensive PDF with contributions, loans, repayments, fines, savings goals, running balance.
- Member listing export to Excel.

### Export Capability
- **PDF:** Barryvdh/DomPDF for group statement, member statement, loan report, meeting minutes, member passbook.
- **CSV:** Native CSV generation for all report types.
- **Excel:** Maatwebsite/Excel for contributions, loans, repayments, fines, members exports.
- **HTML:** Printable HTML views for group statement, loan report.

### Filtering
- Date range filtering on most reports (date_from, date_to).
- Status filtering on loans, fines, contributions.
- Member filtering (own vs. all) based on role.

### Searching
- Name-based search on contributions, loans, fines, members.
- Query parameter based (GET requests).

### Sorting
- Default sorting by latest (descending by ID or date).
- Ledger entries sorted by ID descending.

---

## 11. Notification System

### Notification Types
Defined in `App\Enums\NotificationType`:
- `info` — General information.
- `success` — Successful operations.
- `warning` — Warnings and alerts.
- `error` — Errors and rejections.

### Triggers
Notifications are created programmatically through `NotificationService::notifyUser()`, `notifyGroup()`, and `notifyGroupRole()` methods. They are triggered by:
- Authentication events (login, logout, registration, password change).
- Contribution creation, update, deletion.
- Loan application, approval, rejection, disbursement, repayment, completion.
- Fine issuance, payment.
- Meeting creation, update, deletion, minutes saved, attendance marked.
- Notice publication, update, deletion.
- Social fund request, approval, rejection, disbursement.
- Withdrawal request, approval, rejection.
- Savings goal completion, cancellation.
- Guarantor request, response.
- Join request, payment confirmation.
- Settings update.
- Profile photo update.
- Personal chat message received.

### Recipients
- **Individual:** Targeted user (e.g., contributor, borrower, fined member).
- **Group:** All active members of the group (with optional exclusion of the acting user).
- **Role-based:** All users with a specific role in the group (e.g., all chairpersons, all treasurers).

### Storage
- Database table: `notifications` with user_id, type, title, message, status, reference_type, reference_id, read_at.
- Notifications persist across sessions.

### Display
- Notification index page with paginated listing.
- Dropdown in navbar showing last 8 notifications with unread count badge.
- Unread count API endpoint for dynamic badge updates.

### Read Status
- Individual: `markAsRead()` sets status to 'read' and records read_at timestamp.
- Bulk: `markAllAsRead()` marks all unread notifications as read.
- Unread count query: `Notification::unread()->count()`.

### Automatic Events
- Art commands for automated notification generation:
  - `vicoba:apply-penalties` — Generates late payment fine notifications.
  - `vicoba:remind-meetings` — Sends meeting reminders for meetings within 24 hours.
  - `vicoba:fine-reminders` — Sends reminders for unpaid fines.
  - `vicoba:check-contributions` — Checks contribution status.

### Email Notifications
- `NotificationMail` mailable class.
- Configurable per user via `UserNotificationPreference` model.
- Respects email/in_app preference toggles per notification type.
- Graceful failure handling (logged, does not break notification flow).

---

## 12. Security Features

### Authentication
- Laravel's built-in authentication with session-based login.
- Password hashing via bcrypt (`'password' => 'hashed'` cast in User model).
- Rate limiting on login: `throttle:10,1` (10 attempts per minute).

### Authorization
- Role-based access control via `CheckRole` middleware.
- `role:chairperson`, `role:treasurer`, `role:secretary`, `role:member` middleware aliases.
- Controller-level authorization checks (e.g., `abort(403)`).
- Policy-based authorization for withdrawal requests.
- Data-level isolation: members can only view their own records.

### Password Hashing
- User model casts `password` as `hashed` — automatically hashes on set.
- `Hash::make()` used during registration and password change.
- Password validation requires minimum 8 characters with uppercase, lowercase, and digit.

### Validation
- Server-side validation on all forms and API endpoints.
- `required`, `string`, `email`, `unique`, `numeric`, `min`, `max`, `regex`, `exists`, `confirmed`, `in` rules.
- Custom form request classes: `StoreContributionRequest`, `StoreLoanRequest`, `StoreUserRequest`.
- CSV injection prevention: values starting with `=`, `+`, `-`, `@` are prefixed with tab character.

### CSRF Protection
- `VerifyCsrfToken` middleware enabled in web middleware group.
- `@csrf` directive on all forms.
- `<meta name="csrf-token">` tag in layout head.

### Middleware
- `TrustProxies` — Handles reverse proxy headers.
- `HandleCors` — CORS configuration.
- `PreventRequestsDuringMaintenance` — Maintenance mode.
- `ValidatePostSize` — POST body size validation.
- `TrimStrings` — Trims whitespace from input.
- `ConvertEmptyStringsToNull` — Converts empty strings to null.
- `SetLocaleFromSession` — Sets locale from session (custom middleware).
- `CheckMembership` — Redirects pending members.
- `CheckRole` — Role-based route protection.

### Route Protection
- Guest-only routes for login/register (RedirectIfAuthenticated middleware).
- Auth-only routes wrapped in `Route::middleware(['auth', 'membership.active'])`.
- Role-specific routes with `role:` middleware prefix.

### Mass Assignment Protection
- All models define `$fillable` arrays explicitly.
- No mass assignment vulnerabilities.

### Input Sanitization
- `TrimStrings` middleware trims input.
- `ConvertEmptyStringsToNull` normalizes empty input.
- CSV injection prevention in export methods.

### Session Management
- File-based sessions with 480-minute lifetime.
- Session regeneration on login.
- Session invalidation on logout.
- CSRF token regeneration on logout.

### Error Handling
- Custom error pages: 401, 403, 404, 419, 429, 500, 503.
- `Handler` class in `app/Exceptions/Handler.php`.
- Flash messages for user-friendly error display.

---

## 13. Validation Rules

### Required Fields
- Login: email, password.
- Registration: name, email, password (+ confirmation).
- Contribution: user_id, amount, type.
- Loan: amount, purpose, guarantor_ids, duration_weeks.
- Meeting: title, meeting_date.
- Fine: user_id, type, amount.
- Notice: title, content, priority.
- Social fund disbursement: amount, purpose, description.
- Withdrawal rejection: rejection_reason.

### Unique Constraints
- `email` unique on users table (registration).
- `settings.key` unique on settings table.

### Numeric Validation
- Contribution amount: `numeric|min:1`.
- Loan amount: `numeric|min:1|max:{calculated_max}`.
- Fine amount: `numeric|min:1`.
- Interest rate: `decimal:5,2`.
- Savings goal target: `numeric|min:1000`.

### Date Validation
- Meeting date: `date|after:{30 minutes ago}`.
- Savings goal deadline: `date|after:-1 day`.
- Transaction date: `date`.
- Action task due date: `date|after:today`.

### Business Validation
- Loan amount ≤ contribution-based limit.
- Loan requires 4-week membership period.
- No duplicate active loans per member.
- No duplicate pending withdrawal requests.
- Social fund disbursement ≤ available balance.
- Repayment amount ≤ remaining loan balance.
- Group member capacity not exceeded.
- All guarantors must approve before loan approval.

### Role Validation
- `sex` field: `in:male,female`.
- Attendance status: `in:present,absent,excused`.
- Meeting status: `in:scheduled,completed,cancelled`.
- Loan status transitions enforced in service layer.
- Agenda item status: `in:pending,discussed,skipped`.
- Task status: `in:pending,in_progress,completed,cancelled`.
- Fine type: `in:late_contribution,missed_meeting,late_loan`.
- Contribution type: `in:weekly,social_fund,penalty`.

### Custom Validation
- Phone number regex: `/^(\+?\d{1,3}[-.\s]?)?\d{9,12}$/`.
- Password regex: `/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/` (minimum 8 chars with mixed case and digit).
- Form request classes: `StoreContributionRequest`, `StoreLoanRequest`, `StoreUserRequest`.

---

## 14. Seeder Implementation

### DatabaseSeeder
Orchestrates all seeders in dependency order: `RoleSeeder → UserSeeder → GroupSeeder → ContributionSeeder → LoanSeeder → LedgerSeeder → MeetingSeeder → MeetingAgendaSeeder → FineSeeder → NoticeSeeder → SavingsGoalSeeder → SocialFundDisbursementSeeder → JoinRequestSeeder → LoanGuarantorSeeder → WithdrawalRequestSeeder → AuditSeeder → NotificationSeeder → UserNotificationPreferenceSeeder`.

### RoleSeeder
Creates four roles: chairperson, treasurer, secretary, member with descriptions.

### UserSeeder
Creates 23 users:
- 3 officers: Chairperson (Rehema Said, rehema@gmail.com), Treasurer (Asha Juma, asha@gmail.com), Secretary (Juma Hassan, juma@gmail.com).
- 20 regular members with diverse names, emails, phone numbers, locations (Tanzanian cities), and mixed genders.
- All users have `password` and `is_active: true`.

### GroupSeeder
Creates one group: "Upendo VICOBA Group" with:
- Description, contribution_minimum (10,000 TSh), social_fund_amount (2,000 TSh), registration_fee (100,000 TSh), max_members (30), interest_rate (10%).
- Start date 3 months ago.
- Attaches all 23 users to the group with appropriate roles and `active` status.

### ContributionSeeder
Generates 10 weeks of contribution data:
- 85% payment rate on time, 10% late (3-7 days after), 5% missed.
- Social fund contributions every other week for 90% of members.
- Amounts match group's contribution_minimum and social_fund_amount.

### LoanSeeder
Creates 4 loans representing different states:
1. **Completed loan:** Neema, 100,000 TSh, fully repaid with 2 repayments, amortization schedule generated.
2. **Active loan with overdue installments:** Baraka, 200,000 TSh, partially repaid, amortization schedule with late statuses.
3. **Pending loan:** Amina, 150,000 TSh, awaiting approval.
4. **Active loan:** David, 50,000 TSh, recently disbursed, one partial repayment.

Each active/completed loan has a generated amortization schedule reflecting actual payment history.

### LedgerSeeder
Creates ledger entries mirroring contributions, loans, repayments, and fines to maintain consistent group balance.

### MeetingSeeder
Creates sample meetings with varying statuses (scheduled, completed) and attendance records.

### FineSeeder
Creates sample fines with pending and paid statuses.

### NoticeSeeder
Creates sample notices with different priority levels and publication states.

### Purpose of Seeded Data
The seed data provides a realistic demonstration environment:
- Multiple users across all roles.
- Historical contribution data spanning 10 weeks.
- Loans in various states (pending, active, completed).
- Amortization schedules reflecting real payment patterns.
- Meetings with attendance records.
- Fines in different states.
- A complete transaction ledger.
- Notifications and audit logs.
- Savings goals, social fund disbursements, join requests, and withdrawal requests.

---

## 15. Routes

### Web Routes (`routes/web.php`)

**Public Routes:**
- `GET /` — Welcome page.
- `GET /pending` — Pending membership page (auth required).
- `POST /join-requests/{joinRequest}/payment` — Self-submitted payment (auth required).
- `GET /language/{locale}` — Language toggle (public).

**Guest Routes:**
- `GET/POST /login` — Login form and handler.
- `GET/POST /register` — Registration form and handler.
- `GET/POST /forgot-password` — Forgot password flow.
- `GET/POST /reset-password/{token}` — Password reset flow.

**Authenticated Routes (with membership.active middleware):**
- `GET /dashboard` — Role-based redirect.
- `GET /profile`, `POST /profile/password`, `POST /profile/photo` — Profile management.
- Admin routes (`/admin/*`): users CRUD, groups CRUD, roles CRUD, settings, rules, join-requests.
- Secretary routes (`/secretary/*`): user creation.
- Role dashboards: `/chairperson/dashboard`, `/treasurer/dashboard`, `/secretary/dashboard`, `/member/dashboard`.
- Contributions: full CRUD + bulk + exports.
- Loans: full resource + approve, reject, disburse, repay, guarantor routes.
- Ledger: index + export.
- Meetings: full resource + check-in, attendance, minutes, PDF, agenda, tasks.
- Audit: index, show, export.
- Notifications: index, read, read-all, destroy, unread-count, dropdown, preferences.
- Fines: index, store, pay, export.
- Members: index, show, export, statement, passbook-pdf.
- Repayments: index, export, select-loan.
- Social Fund: index, export.
- Social Fund Disbursements: full CRUD + pending, approve, disburse, reject.
- Chat: index, store, typing, fetch, react.
- Personal Chat: inbox, show, store, fetch, startWith, members search.
- Notices: full CRUD.
- Reports: index + all report types with CSV/PDF/HTML exports.
- Dividends: index, calculate, distribute.
- Withdrawals: index, process, requests CRUD + approve/reject.
- Savings Goals: full resource (except show).
- Lipa Namba: index, create, store, destroy.

**QR Check-in Route (no auth):**
- `GET /meeting-checkin/{token}` — Meeting QR check-in.

### API Routes (`routes/api.php`)

**V1 API (throttle: 60/1):**
- `POST /v1/auth/login` (throttle: 5/1) — API login.
- `POST /v1/auth/register` (throttle: 3/60) — API registration.
- `POST /v1/auth/logout` — API logout (auth:sanctum).
- `GET /v1/users`, `GET /v1/users/{user}` — User listing and detail.
- `GET /v1/groups`, `GET /v1/groups/{group}` — Group listing and detail.
- `GET /v1/contributions`, `GET /v1/contributions/{contribution}` — Contribution listing and detail.
- `GET /v1/loans`, `GET /v1/loans/{loan}` — Loan listing and detail.
- `GET /v1/ledger` — Ledger listing.
- `GET /v1/audit-logs` — Audit log listing.
- `GET /v1/notifications` — User notifications.

### Route Groups and Middleware
- Guest routes grouped with `guest` middleware.
- Authenticated routes grouped with `auth` and `membership.active` middleware.
- Admin routes grouped under `admin` prefix with `role:chairperson` middleware.
- Secretary routes under `secretary` prefix with `role:secretary,chairperson` middleware.
- Role dashboards under role prefixes with corresponding `role:` middleware.
- Reports under `reports` prefix with `role:treasurer,chairperson,secretary` middleware.
- Dividends under `dividends` prefix with `role:treasurer` middleware.

### Named Routes
All routes are named for easy reference:
- `login`, `register`, `logout`, `dashboard`.
- `admin.dashboard`, `admin.users.*`, `admin.groups.*`, `admin.roles.*`, `admin.settings.*`, `admin.join-requests.*`.
- `treasurer.dashboard`, `chairperson.dashboard`, `secretary.dashboard`, `member.dashboard`.
- `contributions.*`, `loans.*`, `repayments.*`, `fines.*`, `meetings.*`.
- `notifications.*`, `audit.*`, `reports.*`, `members.*`.
- `social-fund.*`, `social-fund.disbursements.*`.
- `chat.*`, `personal-chat.*`, `notices.*`.
- `dividends.*`, `withdrawals.*`, `savings-goals.*`, `lipa-namba.*`.

---

## 16. Controllers

### AuthController (`app/Http/Controllers/Auth/AuthController.php`)
- **Responsibilities:** Login, logout, registration, password change, profile photo update, role-based redirect.
- **Methods:** `showLoginForm()`, `login()`, `logout()`, `showRegisterForm()`, `register()`, `changePassword()`, `updateProfilePhoto()`, `redirectBasedOnRole()`.
- **Dependencies:** AuditService, NotificationService.
- **Business Logic:** Active account check, QR check-in redirect, membership status check, join request creation on registration.

### ForgotPasswordController (`app/Http/Controllers/Auth/ForgotPasswordController.php`)
- **Responsibilities:** Password reset flow (show forms, send reset link, reset password).
- **Dependencies:** Uses Laravel's built-in `Password` broker.

### DashboardController (`app/Http/Controllers/DashboardController.php`)
- **Responsibilities:** Role-specific dashboard rendering with statistics, charts, and activity feeds.
- **Methods:** `redirect()`, `treasurer()`, `member()`, `chairperson()`, `secretary()`, `getGroupActivity()`, `getPersonalMemberStats()`.
- **Dependencies:** LedgerRepository, NotificationService.
- **Business Logic:** Aggregates data from multiple models, caches results for 60 seconds.

### ContributionController (`app/Http/Controllers/ContributionController.php`)
- **Responsibilities:** CRUD for contributions, search/filter, CSV/Excel export, member-only view enforcement.
- **Methods:** `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()`, `exportCsv()`, `exportExcel()`.
- **Dependencies:** ContributionService, LedgerService, AuditService, NotificationService.

### BulkContributionController (`app/Http/Controllers/BulkContributionController.php`)
- **Responsibilities:** Bulk entry of contributions for multiple members.
- **Methods:** `create()`, `store()`.

### LoanController (`app/Http/Controllers/LoanController.php`)
- **Responsibilities:** Loan application, listing, approval, rejection, disbursement, repayment, guarantor management, export.
- **Methods:** `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()`, `approve()`, `reject()`, `disburse()`, `createRepayment()`, `repay()`, `pending()`, `guarantorRequests()`, `respondGuarantor()`, `exportCsv()`, `exportExcel()`.
- **Dependencies:** LoanService, LedgerService, AuditService, NotificationService.

### RepaymentController (`app/Http/Controllers/RepaymentController.php`)
- **Responsibilities:** Repayment listing, loan selection for repayment, CSV/Excel export.
- **Methods:** `index()`, `selectLoan()`, `exportCsv()`, `exportExcel()`.

### MeetingController (`app/Http/Controllers/MeetingController.php`)
- **Responsibilities:** Full meeting lifecycle management, attendance, minutes, QR codes, agenda, tasks, PDF export.
- **Methods:** `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()`, `checkIn()`, `markAttendance()`, `saveMinutes()`, `exportPdf()`, `addAgendaItem()`, `updateAgendaItem()`, `removeAgendaItem()`, `addActionTask()`, `updateActionTask()`, `removeActionTask()`.
- **Dependencies:** AuditService, NotificationService, DomPDF, Simple-Qrcode.

### MeetingCheckinController (`app/Http/Controllers/MeetingCheckinController.php`)
- **Responsibilities:** QR code check-in handler.

### NotificationController (`app/Http/Controllers/NotificationController.php`)
- **Responsibilities:** Notification CRUD, read status management, preferences, dropdown.
- **Methods:** `index()`, `markAsRead()`, `markAllAsRead()`, `destroy()`, `unreadCount()`, `dropdown()`, `updatePreferences()`.
- **Dependencies:** NotificationService.

### FineController (`app/Http/Controllers/FineController.php`)
- **Responsibilities:** Fine issuance, payment marking, listing, Excel export.
- **Methods:** `index()`, `store()`, `markAsPaid()`, `exportExcel()`.
- **Dependencies:** LedgerService, AuditService, NotificationService.

### ReportController (`app/Http/Controllers/ReportController.php`)
- **Responsibilities:** Generate all report types (HTML, PDF, CSV).
- **Methods:** `index()`, `groupStatement()`, `groupStatementCsv()`, `memberStatement()`, `memberStatementCsv()`, `loanReport()`, `loanReportCsv()`, `overdueRepayments()`, `overdueRepaymentsCsv()`, `finesReport()`, `finesReportCsv()`, `attendanceReport()`, `attendanceReportCsv()`, `groupStatementHtml()`, `loanReportHtml()`, `loanAging()`, `loanAgingCsv()`, `profitLoss()`, `financialStatement()`, `memberPassbook()`.
- **Dependencies:** LedgerRepository, DomPDF.

### MemberController (`app/Http/Controllers/MemberController.php`)
- **Responsibilities:** Member listing, profile view, personal statement, passbook PDF, Excel export.
- **Methods:** `index()`, `show()`, `statement()`, `exportExcel()`, `exportPassbookPdf()`.

### AuditController (`app/Http/Controllers/AuditController.php`)
- **Responsibilities:** Audit log listing, detail view, CSV export, filtering.
- **Methods:** `index()`, `show()`, `exportCsv()`.

### LedgerController (`app/Http/Controllers/LedgerController.php`)
- **Responsibilities:** Transaction ledger listing and CSV export.

### NoticeController (`app/Http/Controllers/NoticeController.php`)
- **Responsibilities:** Full CRUD for notices with publish/draft workflow.
- **Methods:** `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()`.

### ChatController (`app/Http/Controllers/ChatController.php`)
- **Responsibilities:** Group chat messaging, reactions, typing indicators, message polling.
- **Methods:** `index()`, `store()`, `typing()`, `fetch()`, `react()`.
- **Dependencies:** AuditService.

### PersonalChatController (`app/Http/Controllers/PersonalChatController.php`)
- **Responsibilities:** Private messaging inbox, conversations, member search.
- **Methods:** `inbox()`, `show()`, `store()`, `fetch()`, `startWith()`, `members()`.
- **Dependencies:** AuditService, NotificationService.

### SocialFundDisbursementController (`app/Http/Controllers/SocialFundDisbursementController.php`)
- **Responsibilities:** Social fund disbursement request workflow (create, approve, disburse, reject).
- **Methods:** `index()`, `create()`, `store()`, `show()`, `pending()`, `approve()`, `disburse()`, `reject()`.
- **Dependencies:** AuditService, NotificationService.

### SocialFundController (`app/Http/Controllers/SocialFundController.php`)
- **Responsibilities:** Social fund overview and CSV export.

### JoinRequestController (`app/Http/Controllers/JoinRequestController.php`)
- **Responsibilities:** New member onboarding workflow.
- **Methods:** `index()`, `show()`, `approve()`, `confirmPayment()`, `submitPayment()`, `reject()`, `pendingPage()`.
- **Dependencies:** AuditService, NotificationService.

### WithdrawalRequestController (`app/Http/Controllers/WithdrawalRequestController.php`)
- **Responsibilities:** Withdrawal request workflow with approval and membership deactivation.
- **Methods:** `index()`, `store()`, `approve()`, `reject()`.
- **Dependencies:** LedgerService, AuditService, NotificationService.

### WithdrawalController (`app/Http/Controllers/WithdrawalController.php`)
- **Responsibilities:** Withdrawal balance display and processing.

### DividendController (`app/Http/Controllers/DividendController.php`)
- **Responsibilities:** Dividend calculation and distribution.
- **Methods:** `index()`, `calculate()`, `distribute()`.
- **Dependencies:** LedgerService, AuditService, NotificationService.

### SavingsGoalController (`app/Http/Controllers/SavingsGoalController.php`)
- **Responsibilities:** CRUD for personal savings goals with contribution syncing.
- **Methods:** `index()`, `create()`, `store()`, `edit()`, `update()`, `destroy()`.
- **Dependencies:** AuditService, NotificationService.

### UserController (`app/Http/Controllers/UserController.php`)
- **Responsibilities:** Admin user management, CSV export.

### GroupController (`app/Http/Controllers/GroupController.php`)
- **Responsibilities:** Group management, member add/remove.

### GroupRuleController (`app/Http/Controllers/GroupRuleController.php`)
- **Responsibilities:** View/edit group rules.

### RoleManagementController (`app/Http/Controllers/RoleManagementController.php`)
- **Responsibilities:** CRUD for roles.

### SettingsController (`app/Http/Controllers/SettingsController.php`)
- **Responsibilities:** System settings management.
- **Methods:** `index()`, `update()`.
- **Dependencies:** AuditService, NotificationService.

### LipaNambaController (`app/Http/Controllers/LipaNambaController.php`)
- **Responsibilities:** Lipa Namba payment record management.

### Api/AuthController (`app/Http/Controllers/Api/AuthController.php`)
- **Responsibilities:** API authentication (login, register, logout) using Sanctum.

---

## 17. Models

### User (`app/Models/User.php`)
- **Traits:** HasApiTokens, HasFactory, Notifiable.
- **Fillable:** name, email, password, phone, sex, location, profile_photo, is_active.
- **Casts:** email_verified_at (datetime), password (hashed), is_active (boolean).
- **Relationships:**
  - `roles()` — belongsToMany(Role)
  - `groups()` — belongsToMany(Group) via group_members with pivot (status, role_id, joined_at)
  - `groupMembers()` — hasMany(GroupMember)
  - `contributions()` — hasMany(Contribution)
  - `loans()` — hasMany(Loan)
  - `guaranteedLoans()` — hasMany(LoanGuarantor)
  - `transactions()` — hasMany(TransactionLedger)
  - `fines()` — hasMany(Fine)
  - `vicobaNotifications()` — hasMany(Notification)
  - `auditLogs()` — hasMany(AuditLog)
  - `notificationPreferences()` — hasMany(UserNotificationPreference)
  - `createdMeetings()` — hasMany(Meeting, 'created_by')
  - `attendances()` — hasMany(Attendance)
- **Accessors:** `getProfilePhotoUrlAttribute()`, `getInitialAttribute()`.
- **Methods:** `hasRole(string)`, `getMaxLoanAmount(int)`.

### Group (`app/Models/Group.php`)
- **Fillable:** name, description, contribution_minimum, social_fund_amount, registration_fee, max_members, rules, interest_rate, start_date, status.
- **Casts:** contribution_minimum (decimal:2), social_fund_amount (decimal:2), registration_fee (decimal:2), interest_rate (decimal:2), start_date (date), max_members (integer).
- **Relationships:** users (belongsToMany), groupMembers (hasMany), members (hasMany), contributions (hasMany), loans (hasMany), transactions (hasMany), fines (hasMany), meetings (hasMany).

### Role (`app/Models/Role.php`)
- **Fillable:** name, description.
- **Relationships:** users (belongsToMany).

### GroupMember (`app/Models/GroupMember.php`)
- **Fillable:** user_id, group_id, status, role_id, joined_at, activated_at.
- **Relationships:** user (belongsTo), group (belongsTo), role (belongsTo, 'role_id').

### Contribution (`app/Models/Contribution.php`)
- **Fillable:** group_id, user_id, amount, type, status, transaction_date, notes.
- **Relationships:** group (belongsTo), user (belongsTo).

### Loan (`app/Models/Loan.php`)
- **Fillable:** group_id, user_id, amount, interest_rate, total_payable, duration_weeks, purpose, status, approved_by, approved_at, disbursed_by, disbursed_at, notes.
- **Relationships:** group, user, approvedBy (User), disbursedBy (User), repayments (hasMany), schedules (hasMany LoanAmortization), guarantors (hasMany LoanGuarantor).

### LoanRepayment (`app/Models/LoanRepayment.php`)
- **Fillable:** loan_id, amount, payment_date, notes, recorded_by.
- **Relationships:** loan (belongsTo), recordedBy (User).

### LoanAmortization (`app/Models/LoanAmortization.php`)
- **Fillable:** loan_id, installment_number, amount, principal, interest, paid_amount, due_date, status.
- **Relationships:** loan (belongsTo).

### LoanGuarantor (`app/Models/LoanGuarantor.php`)
- **Fillable:** loan_id, user_id, guaranteed_amount, status, responded_at.
- **Relationships:** loan (belongsTo), user (belongsTo).

### Meeting (`app/Models/Meeting.php`)
- **Fillable:** group_id, title, meeting_date, location, created_by, status, notes, minutes.
- **Relationships:** group, createdBy (User), attendances (hasMany), agendaItems (hasMany MeetingAgendaItem), actionTasks (hasMany MeetingActionTask).

### Attendance (`app/Models/Attendance.php`)
- **Table:** attendance (custom table name).
- **Fillable:** meeting_id, user_id, status, checked_in_at.
- **Scopes:** `scopePresent()`.
- **Relationships:** meeting, user.

### Fine (`app/Models/Fine.php`)
- **Fillable:** group_id, user_id, type, amount, status, reason, paid_at.
- **Relationships:** group, user.

### TransactionLedger (`app/Models/TransactionLedger.php`)
- **Table:** transactions_ledger.
- **Fillable:** group_id, user_id, type, direction, amount, balance_before, balance_after, reference_type, reference_id, description.
- **Relationships:** group, user.

### Notification (`app/Models/Notification.php`)
- **Fillable:** user_id, type, title, message, status, reference_type, reference_id, read_at.
- **Scopes:** `scopeUnread()`.
- **Relationships:** user.

### AuditLog (`app/Models/AuditLog.php`)
- **Fillable:** user_id, action_type, model_type, model_id, description, old_values, new_values, ip_address, user_agent.
- **Casts:** old_values (json), new_values (json).
- **Relationships:** user.

### ChatMessage (`app/Models/ChatMessage.php`)
- **Fillable:** group_id, user_id, reply_to_id, message, attachment_path, attachment_type, attachment_name.
- **Relationships:** group, user, replyTo (self), replies (hasMany self), reactions (hasMany ChatMessageReaction).

### ChatMessageReaction (`app/Models/ChatMessageReaction.php`)
- **Fillable:** chat_message_id, user_id, reaction.
- **Relationships:** message (ChatMessage), user.

### Conversation (`app/Models/Conversation.php`)
- **Fillable:** user_one_id, user_two_id, last_message_id, last_message_at.
- **Relationships:** userOne, userTwo, lastMessage (PersonalMessage), messages (hasMany PersonalMessage).
- **Methods:** `otherUser()`, `getOtherUserId()`, `unreadCount()`, `findOrCreateBetween()`.

### PersonalMessage (`app/Models/PersonalMessage.php`)
- **Fillable:** conversation_id, user_id, message, attachment_path, attachment_type, attachment_name, is_read, read_at.
- **Relationships:** conversation, user.
- **Methods:** `markAsRead()`.

### Notice (`app/Models/Notice.php`)
- **Fillable:** group_id, user_id, title, content, priority, published_at.
- **Scopes:** `scopePublished()`.
- **Relationships:** group, user.

### SavingsGoal (`app/Models/SavingsGoal.php`)
- **Fillable:** group_id, user_id, name, target_amount, current_amount, deadline, status.
- **Relationships:** group, user.
- **Methods:** `progress()` returns percentage.

### SocialFundDisbursement (`app/Models/SocialFundDisbursement.php`)
- **Fillable:** group_id, user_id, amount, purpose, description, beneficiary, status, approved_by, approved_at, disbursed_by, disbursed_at, rejected_by, rejected_at, rejection_reason.
- **Scopes:** `scopePending()`.
- **Relationships:** group, user, approvedBy, disbursedBy, rejectedBy.

### JoinRequest (`app/Models/JoinRequest.php`)
- **Fillable:** user_id, group_id, status, registration_fee, backpay_amount, total_amount, notes, payment_id, approved_by, rejected_by, rejection_reason, approved_at, rejected_at.
- **Scopes:** `scopePending()`.
- **Relationships:** user, group, payment (LipaNambaPayment), approvedBy, rejectedBy.

### WithdrawalRequest (`app/Models/WithdrawalRequest.php`)
- **Fillable:** group_id, user_id, amount, status, notes, approved_by, approved_at, rejected_by, rejected_at, rejection_reason.
- **Relationships:** group, user, approver, rejecter.

### Setting (`app/Models/Setting.php`)
- **Fillable:** key, value, group, label, type.
- **Methods:** `get()` (cached), `set()`, `getGroup()`.

### UserNotificationPreference (`app/Models/UserNotificationPreference.php`)
- **Fillable:** user_id, notification_type, email, in_app.
- **Casts:** email (boolean), in_app (boolean).
- **Methods:** `wantsEmail()`, `wantsInApp()`.

### MeetingAgendaItem (`app/Models/MeetingAgendaItem.php`)
- **Fillable:** meeting_id, title, description, order, duration_minutes, status.
- **Relationships:** meeting.

### MeetingActionTask (`app/Models/MeetingActionTask.php`)
- **Fillable:** meeting_id, assigned_to, title, description, due_date, status.
- **Relationships:** meeting, assignedTo (User).

### MeetingCheckinToken (`app/Models/MeetingCheckinToken.php`)
- **Fillable:** meeting_id, token, expires_at, used.
- **Methods:** `generateFor()`, `isExpired()`, `isValid()`.
- **Relationships:** meeting.

### LipaNambaPayment (`app/Models/LipaNambaPayment.php`)
- **Fillable:** group_id, user_id, amount, reference, phone, notes, paid_at.
- **Relationships:** user, group.

---

## 18. File Storage

### Profile Photos
- Stored in `storage/app/public/profile-photos/`.
- Accessible via `public/storage/profile-photos/` (requires `php artisan storage:link`).
- Old photo deleted before storing new one (`unlink()`).
- URL generated via `asset('storage/' . $path)` in `User::getProfilePhotoUrlAttribute()`.
- Validation: image types (jpeg, png, jpg, gif, webp), max 2MB.

### Chat Attachments
- Group chat attachments stored in `storage/app/public/chat-attachments/`.
- Personal chat attachments stored in the same directory.
- Accessible via `asset('storage/' . $path)`.
- Types classified as `image` (jpg, jpeg, png, gif, webp) or `document` (pdf, doc, docx, xls, xlsx, txt, csv).
- Validation: max 5MB.

### Storage Configuration
- `FILESYSTEM_DISK=local` in `.env`.
- Local disk uses `storage/app/public/`.
- Public access via symbolic link (`php artisan storage:link`).

---

## 19. APIs

### Authentication Endpoints
| Endpoint | Method | Auth | Rate Limit | Description |
|---|---|---|---|---|
| `/api/v1/auth/login` | POST | No | 5/min | User login, returns Sanctum token |
| `/api/v1/auth/register` | POST | No | 3/60s | User registration |
| `/api/v1/auth/logout` | POST | Sanctum | 60/min | Invalidate token |

### Data Endpoints
| Endpoint | Method | Auth | Description |
|---|---|---|---|
| `/api/v1/users` | GET | Sanctum | Paginated user listing (20/page) |
| `/api/v1/users/{user}` | GET | Sanctum | User detail with roles, groups, contributions, loans |
| `/api/v1/groups` | GET | Sanctum | Paginated group listing with member counts |
| `/api/v1/groups/{group}` | GET | Sanctum | Group detail with members, contributions |
| `/api/v1/contributions` | GET | Sanctum | Paginated contribution listing (20/page) |
| `/api/v1/contributions/{contribution}` | GET | Sanctum | Contribution detail |
| `/api/v1/loans` | GET | Sanctum | Paginated loan listing (20/page) |
| `/api/v1/loans/{loan}` | GET | Sanctum | Loan detail with repayments |
| `/api/v1/ledger` | GET | Sanctum | Paginated ledger listing (20/page) |
| `/api/v1/audit-logs` | GET | Sanctum | Paginated audit log listing (20/page) |
| `/api/v1/notifications` | GET | Sanctum | User's notifications (20/page) |

### Response Format
- Paginated responses wrapped in `ApiResponse::paginated()` helper.
- Single resources wrapped in API Resource classes (`UserResource`, `GroupResource`, `ContributionResource`, `LoanResource`, `LedgerResource`, `AuditLogResource`).
- JSON format throughout.

### Authentication
- Laravel Sanctum token-based authentication.
- `auth:sanctum` middleware on protected endpoints.
- Global throttle: 60 requests per minute.

---

## 20. Performance Features

### Pagination
- All listing views use `->paginate(15)` for web and `->paginate(20)` for API.
- Laravel's built-in paginator handles page links and query parameters.

### Caching
- **Dashboard statistics:** Cached for 60 seconds using `Cache::remember()` with role/ID-specific keys.
- **Chart data:** Cached for 120 seconds.
- **Settings:** `Cache::rememberForever()` with cache invalidation on update.
- **Default group:** Cached for 3600 seconds via `Cache::put()`.
- **Typing indicators:** Cached with 10-second TTL.

### Database Optimization
- **Indexes:** Dedicated migration `2026_07_03_000004_add_audit_ledger_indexes` adds indexes on audit_logs and transactions_ledger for frequently queried columns.
- **Eager loading:** Consistent use of `with()` for relationship loading (e.g., `Loan::with('user', 'repayments', 'group')`).
- **Chunk processing:** `Loan::chunk(50, ...)` in penalty application for memory efficiency.
- **Aggregate queries:** Direct SQL aggregation using `selectRaw()` for dashboard statistics instead of fetching all records.
- **Lazy collections:** Used where appropriate for large datasets.

### Query Optimization
- Filtered queries with `whereHas()` for relationship-based filtering.
- Distinct count queries for member statistics.
- Selective column loading with `select()` on aggregate queries.

---

## 21. Error Handling

### Validation Errors
- Server-side validation errors displayed inline next to form fields using Blade `@error` directives.
- Flash error messages via `->with('error', 'message')`.
- Session-based flash messages for redirect scenarios.

### Custom Error Pages
- `resources/views/errors/401.blade.php` — Unauthorized.
- `resources/views/errors/403.blade.php` — Forbidden.
- `resources/views/errors/404.blade.php` — Not Found.
- `resources/views/errors/419.blade.php` — Page Expired (CSRF).
- `resources/views/errors/429.blade.php` — Too Many Requests.
- `resources/views/errors/500.blade.php` — Server Error.
- `resources/views/errors/503.blade.php` — Service Unavailable.

### Exception Handling
- `app/Exceptions/Handler.php` — Global exception handler.
- Business logic exceptions caught and converted to user-friendly messages (e.g., `RuntimeException` in `LoanService` caught in controller, displayed via `->with('error')`).

### Flash Messages
- Success messages displayed as green toast notifications (auto-dismiss 5 seconds).
- Error messages displayed as red toast notifications.
- Session-based flash data (`session('success')`, `session('error')`).

### Logging
- Notification email failures logged via `Log::debug()`.
- Broadcast event failures logged via `Log::debug()`.
- Laravel's logging channels configured (stack channel, debug level).

---

## 22. Local Deployment

### Requirements
- PHP 8.1+
- MySQL 8
- Composer
- Node.js and NPM
- Laravel CLI (artisan)

### Configuration
1. **Environment Variables:** `.env` file with database credentials, app URL, mail settings.
2. **Database:** MySQL database `vicoba_db` created with user `vicoba` and password `vicoba_pass_2026`.
3. **Dependencies:** `composer install` (PHP), `npm install` (JS).
4. **Key Generation:** `php artisan key:generate`.
5. **Migration:** `php artisan migrate` — runs all 50+ migrations.
6. **Seeding:** `php artisan db:seed` — runs `DatabaseSeeder` which calls 18 seeders.
7. **Storage Link:** `php artisan storage:link` — creates public symlink for file storage.
8. **Assets:** `npm run build` (Vite) — compiles Tailwind CSS and JavaScript.
9. **Server:** `php artisan serve` — starts development server at `http://localhost:8000`.

### Default Login Credentials
| Email | Password | Role |
|---|---|---|
| rehema@gmail.com | password | Chairperson |
| asha@gmail.com | password | Treasurer |
| juma@gmail.com | password | Secretary |
| neema@gmail.com | password | Member |
| baraka@gmail.com | password | Member |

### Docker Support
- `Dockerfile` and `docker-compose.yml` present for containerized deployment.

---

## 23. Completed Features Checklist

- [x] User registration with role assignment
- [x] Login with email/password
- [x] Remember Me functionality
- [x] Logout with session invalidation
- [x] Forgot password / reset password flow
- [x] Role-based access control (4 roles)
- [x] Role-based sidebar navigation
- [x] Role-based dashboard separation (4 dashboards)
- [x] Dashboard statistics with caching
- [x] Dashboard charts (Chart.js)
- [x] Dashboard activity feeds
- [x] Member management (listing, search, profile view)
- [x] Member passbook PDF export
- [x] Member statement page
- [x] Member Excel export
- [x] Contribution recording (weekly, social fund, penalty)
- [x] Contribution CRUD
- [x] Bulk contribution entry
- [x] Contribution search/filter
- [x] Contribution CSV/Excel export
- [x] Contribution weekly/monthly KPIs
- [x] Loan application with amount validation
- [x] Loan guarantor system
- [x] Loan approval workflow
- [x] Loan disbursement
- [x] Amortization schedule generation
- [x] Loan repayment recording
- [x] Amortization status tracking (paid/partial/pending/late)
- [x] Loan completion detection
- [x] Loan pending approvals page
- [x] Loan CSV/Excel export
- [x] Repayment listing and export
- [x] Meeting CRUD
- [x] Meeting agenda items (CRUD with ordering)
- [x] Meeting action tasks (assign, status tracking)
- [x] Meeting attendance marking
- [x] QR code check-in for meetings
- [x] Meeting minutes recording
- [x] Meeting PDF export (DomPDF)
- [x] Meeting statistics
- [x] Fine issuance
- [x] Fine payment marking
- [x] Fine CSV/Excel export
- [x] Fine KPIs
- [x] Social fund balance tracking
- [x] Social fund disbursement request workflow
- [x] Social fund approval/disbursement/rejection
- [x] Social fund balance validation
- [x] Social fund CSV export
- [x] Notification system (in-app + email)
- [x] Notification preferences (per-type toggles)
- [x] Notification dropdown (navbar)
- [x] Unread count badge
- [x] Mark as read / mark all as read
- [x] Notification deletion
- [x] Group chat with reactions
- [x] Group chat replies
- [x] Group chat file attachments
- [x] Group chat typing indicator
- [x] Group chat message polling
- [x] Personal chat (inbox)
- [x] Personal chat conversations
- [x] Personal chat file attachments
- [x] Personal chat read receipts
- [x] Personal chat member search
- [x] Notice board (CRUD)
- [x] Notice publish/draft workflow
- [x] Notice priority levels
- [x] Audit logging (all operations)
- [x] Audit log listing with filtering
- [x] Audit log detail view
- [x] Audit log CSV export
- [x] Transaction ledger
- [x] Ledger balance tracking
- [x] Ledger CSV export
- [x] Ledger reversal entries
- [x] Dividend calculation (30% profit share)
- [x] Dividend distribution
- [x] Withdrawal request workflow
- [x] Withdrawal approval with membership deactivation
- [x] Withdrawal balance calculation
- [x] Join request management
- [x] Join request approval/activation
- [x] Join request payment confirmation
- [x] Self-submitted payment for join requests
- [x] Pending membership page
- [x] Savings goals CRUD
- [x] Savings goal progress tracking
- [x] Savings goal auto-completion
- [x] Lipa Namba payment records
- [x] Group rules management
- [x] Settings management (chairperson)
- [x] Role management (CRUD)
- [x] User management (CRUD, admin)
- [x] User CSV export
- [x] Group management
- [x] Profile view
- [x] Profile password change
- [x] Profile photo upload/change
- [x] Language switching (English/Swahili)
- [x] Dark mode support
- [x] Responsive design
- [x] Group statement report (PDF/CSV/HTML)
- [x] Member statement report (PDF/CSV)
- [x] Loan report (PDF/CSV/HTML)
- [x] Overdue repayments report
- [x] Fines report (view/CSV)
- [x] Attendance report (view/CSV)
- [x] Loan aging analysis (view/CSV)
- [x] Profit/loss statement
- [x] Financial statement
- [x] Member passbook report
- [x] Artisan commands (penalties, reminders, cleanup, backup)
- [x] Form validation (server-side, all forms)
- [x] CSRF protection
- [x] Rate limiting
- [x] CSV injection prevention
- [x] Mass assignment protection
- [x] Password hashing
- [x] Custom error pages (401-503)
- [x] Toast notifications (auto-dismiss)
- [x] Loading states on form submission
- [x] Reusable Blade components (15+)
- [x] Event/listener architecture (ContributionCreated, LoanApproved, NotificationCreated)
- [x] Repository pattern (BaseRepository, LedgerRepository, LoanRepository, ContributionRepository, UserRepository)
- [x] Service layer (AuditService, ContributionService, LedgerService, LoanService, NotificationService)
- [x] API endpoints with Sanctum authentication
- [x] Database seeding with realistic data

---

## 24. Partially Implemented Features

- **Email Notifications:** The `NotificationMail` mailable is defined and integrated into `NotificationService`, but email delivery depends on mail server configuration (SMTP). In the current setup, mail is configured for Mailpit (development mail catcher) which may not be running.
- **Broadcasting:** The `BroadcastServiceProvider` is registered and `BROADCAST_DRIVER=log` is set, but real-time WebSocket broadcasting (Pusher) is not configured. Chat and notifications use polling instead of WebSockets.
- **Lipa Namba (M-Pesa Integration):** Lipa Namba records are stored in the database, but actual M-Pesa API integration (STK push, callback handling) is not implemented. It serves as a manual record-keeping feature.
- **Scheduled Tasks:** Artisan commands exist (`ApplyLatePenalties`, `SendMeetingReminders`, `SendFineReminders`, `CleanupNotifications`, `ProcessRecurringContributions`, `DatabaseBackup`, `CheckContributionStatus`) but are not wired to the scheduler in `Console/Kernel.php`.

---

## 25. Features Not Implemented

- **Real-time WebSocket Chat:** Chat uses polling (`/chat/fetch` endpoint) instead of Laravel Echo with WebSockets. No Pusher/Socket.io integration.
- **M-Pesa API Integration:** No STK push, callback URL handling, or automatic payment verification. Lipa Namba is manual record-keeping only.
- **SMS Notifications:** Only in-app and email notifications are implemented. No SMS gateway (e.g., Twilio, Africa's Talking) integration.
- **Multi-Group Support:** The system operates in single-group mode (`defaultGroupId()` returns the first group). Multi-group switching or management is not implemented.
- **Email Verification:** `email_verified_at` column exists but email verification flow is not implemented.
- **Two-Factor Authentication:** Not implemented.
- **File Versioning:** Chat attachments are stored without version control; old attachments are not tracked.
- **Advanced Analytics/Dashboards:** No advanced data visualization beyond basic Chart.js line charts.
- **Automated Scheduled Tasks:** Artisan commands exist but are not registered in the scheduler for automatic execution.
- **Role Permission Granularity:** Roles are checked by name string, not a fine-grained permission matrix.
- **Mobile App/API:** The API is read-only; no mobile application is built.
- **Data Import:** No CSV/data import feature for bulk member or contribution data.
- **Recurring Contributions Automation:** `ProcessRecurringContributions` command exists but is not wired to the scheduler.

---

## 26. Technical Challenges Solved

### Contribution-Based Loan Limit
The system enforces a lending limit based on each member's total confirmed weekly contributions minus their active loan principal. This required a `getMaxLoanAmount()` method on the User model that queries contributions and loans in real-time.

### Amortization Schedule Management
Generating and maintaining amortization schedules required implementing a `generateAmortizationSchedule()` method in `LoanService` that creates equal weekly installments, and an `updateAmortizationStatus()` method that recalculates installment statuses after each repayment, handling partial payments and late detection.

### Ledger Balance Tracking
The transaction ledger maintains a running balance by calculating `balance_before` and `balance_after` for each entry. The `LedgerService::createEntry()` method retrieves the current balance before creating each entry, and `reverseEntry()` handles deletions by creating counter-entries.

### Multi-Level Notification Dispatch
The `NotificationService` supports three notification scopes (user, group, role-based) with per-user preference checking for both in-app and email delivery. This required a `UserNotificationPreference` model with wildcard fallback support.

### QR Code Meeting Check-in
Meeting check-in uses a token-based URL that works without initial authentication. The `MeetingCheckinToken` model generates unique 64-character tokens with 24-hour expiry. The check-in route is outside the auth middleware group, and users are redirected to login if not authenticated.

### Loan Guarantor Workflow
The guarantor system required a many-to-many relationship through the `loan_guarantors` table, with a response workflow where each guarantor individually approves/rejects, and the loan can only be approved when all guarantors have approved.

### Pending Membership Flow
New registrations create a `GroupMember` record with `pending` status and a `JoinRequest` record. The `CheckMembership` middleware redirects pending members to a waiting page, preventing access to the main application until the chairperson approves.

### CSV Injection Prevention
Export methods sanitize values to prevent CSV injection attacks. Values starting with `=`, `+`, `-`, `@`, or control characters are prefixed with a tab character.

### Caching Strategy
Dashboard statistics are cached with role-specific keys and 60-second TTL. Settings use `Cache::rememberForever()` with explicit invalidation on update. The default group is cached for one hour.

---

## 27. Future Technical Improvements

- **WebSocket Integration:** Replace polling-based chat with Laravel Echo and a WebSocket server (e.g., Soketi, Pusher) for true real-time messaging and notification delivery.
- **Scheduled Task Automation:** Register all artisan commands in `Console/Kernel.php` scheduler for automated execution (penalty application, meeting reminders, contribution checks, notification cleanup, database backup).
- **M-Pesa API Integration:** Implement STK push and callback handling for automatic payment verification and recording.
- **SMS Notifications:** Integrate with Africa's Talking or Twilio for SMS notification delivery.
- **Multi-Group Support:** Extend the `defaultGroupId()` helper to support group selection/switching for users who belong to multiple groups.
- **Role-Permission Matrix:** Replace string-based role checks with a granular permission system (e.g., Spatie Permission package).
- **API Expansion:** Add write endpoints to the API for mobile application support.
- **Data Import:** Implement CSV import for bulk member registration and contribution data entry.
- **Two-Factor Authentication:** Add TOTP or SMS-based 2FA for enhanced account security.
- **Email Verification:** Implement the email verification flow for new registrations.
- **Advanced Reporting:** Add more sophisticated analytics with drill-down capabilities and date range comparison.
- **Mobile-Responsive Optimization:** Further optimize the UI for mobile devices with touch-friendly interactions.
- **Database Indexing:** Add additional indexes on frequently queried columns as the dataset grows.
- **Queue Workers:** Implement queue-based notification delivery for better performance under load.
- **Unit and Feature Tests:** Expand the test suite to cover critical business logic paths.
