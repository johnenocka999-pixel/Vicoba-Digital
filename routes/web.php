<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\BulkContributionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PersonalChatController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DividendController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\LipaNambaController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingCheckinController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RepaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\GroupRuleController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SocialFundController;
use App\Http\Controllers\SocialFundDisbursementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\WithdrawalRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

// Pending membership page (accessible without membership check)
Route::get('/pending', [JoinRequestController::class, 'pendingPage'])
    ->middleware('auth')
    ->name('membership.pending');

// Self-submitted payment for pending join requests
Route::post('/join-requests/{joinRequest}/payment', [JoinRequestController::class, 'submitPayment'])
    ->middleware('auth')
    ->name('join-requests.payment');

// Language toggle (public — guests can switch too)
Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'sw'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }

    return back();
})->name('language.switch');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Logout accessible to all authenticated users (including pending)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated routes (requires active membership)
Route::middleware(['auth', 'membership.active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    // Profile
    Route::get('/profile', fn () => view('profile.show'))->name('profile');
    Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
    Route::post('/profile/photo', [AuthController::class, 'updateProfilePhoto'])->name('profile.photo');

    // Admin
    Route::prefix('admin')->middleware('role:chairperson')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'chairperson'])->name('admin.dashboard');
        Route::resource('users', UserController::class)->names('admin.users');
        Route::get('/users/export/csv', [UserController::class, 'exportCsv'])->name('admin.users.export');
        Route::resource('groups', GroupController::class)->names('admin.groups');
        Route::post('/groups/{group}/members', [GroupController::class, 'addMember'])->name('admin.groups.members.add');
        Route::delete('/groups/{group}/members/{user}', [GroupController::class, 'removeMember'])->name('admin.groups.members.remove');
        // Route removed in single-group mode
        Route::resource('roles', RoleManagementController::class)->except(['show'])->names('admin.roles');
        Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');

        // Group Rules
        Route::get('/rules/edit', [GroupRuleController::class, 'edit'])->name('admin.groups.rules.edit');
        Route::post('/rules', [GroupRuleController::class, 'update'])->name('admin.groups.rules.update');

        // All authenticated users can view rules
        Route::get('/rules', [GroupRuleController::class, 'index'])->name('admin.groups.rules')->withoutMiddleware('role:chairperson');

        // Join Requests
        Route::get('/join-requests', [JoinRequestController::class, 'index'])->name('admin.join-requests.index');
        Route::get('/join-requests/{joinRequest}', [JoinRequestController::class, 'show'])->name('admin.join-requests.show');
        Route::post('/join-requests/{joinRequest}/approve', [JoinRequestController::class, 'approve'])->name('admin.join-requests.approve');
        Route::post('/join-requests/{joinRequest}/confirm-payment', [JoinRequestController::class, 'confirmPayment'])->name('admin.join-requests.confirm-payment');
        Route::post('/join-requests/{joinRequest}/reject', [JoinRequestController::class, 'reject'])->name('admin.join-requests.reject');
    });

    // Secretary member management
    Route::prefix('secretary')->middleware('role:secretary,chairperson')->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])->name('secretary.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('secretary.users.store');
    });

    // Role dashboards
    foreach (['treasurer', 'chairperson', 'secretary'] as $role) {
        Route::prefix($role)->middleware("role:{$role},chairperson")->group(function () use ($role) {
            Route::get('/dashboard', [DashboardController::class, $role])->name("{$role}.dashboard");
        });
    }
    Route::prefix('member')->middleware('role:member')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'member'])->name('member.dashboard');
    });

    // Contributions
    Route::get('/contributions/export/csv', [ContributionController::class, 'exportCsv'])->name('contributions.export');
    Route::get('/contributions/export/excel', [ContributionController::class, 'exportExcel'])->name('contributions.export.excel');
    Route::get('/contributions/bulk/create', [BulkContributionController::class, 'create'])->name('contributions.bulk.create')->middleware('role:treasurer');
    Route::post('/contributions/bulk/store', [BulkContributionController::class, 'store'])->name('contributions.bulk.store')->middleware('role:treasurer');
    Route::get('/contributions', [ContributionController::class, 'index'])->name('contributions.index');
    Route::get('/contributions/create', [ContributionController::class, 'create'])->name('contributions.create')->middleware('role:treasurer');
    Route::post('/contributions', [ContributionController::class, 'store'])->name('contributions.store')->middleware('role:treasurer');
    Route::get('/contributions/{contribution}', [ContributionController::class, 'show'])->name('contributions.show');
    Route::get('/contributions/{contribution}/edit', [ContributionController::class, 'edit'])->name('contributions.edit')->middleware('role:treasurer');
    Route::put('/contributions/{contribution}', [ContributionController::class, 'update'])->name('contributions.update')->middleware('role:treasurer');
    Route::delete('/contributions/{contribution}', [ContributionController::class, 'destroy'])->name('contributions.destroy')->middleware('role:treasurer');

    // Loans
    Route::get('/loans/pending/all', [LoanController::class, 'pending'])->name('loans.pending')->middleware('role:chairperson');
    Route::get('/loans/export/csv', [LoanController::class, 'exportCsv'])->name('loans.export');
    Route::get('/loans/export/excel', [LoanController::class, 'exportExcel'])->name('loans.export.excel');
    Route::resource('loans', LoanController::class);
    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve')->middleware('role:chairperson');
    Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject')->middleware('role:chairperson');
    Route::post('/loans/{loan}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse')->middleware('role:treasurer');
    Route::get('/loans/{loan}/repay/create', [LoanController::class, 'createRepayment'])->name('loans.repay.create')->middleware('role:treasurer');
    Route::post('/loans/{loan}/repay', [LoanController::class, 'repay'])->name('loans.repay')->middleware('role:treasurer');
    Route::patch('/loans/{loan}/guarantors/{guarantor}/respond', [LoanController::class, 'respondGuarantor'])->name('loans.guarantors.respond');
    Route::get('/guarantor-requests', [LoanController::class, 'guarantorRequests'])->name('guarantor-requests.index');

    // Ledger
    Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index')->middleware('role:treasurer');
    Route::get('/ledger/export/csv', [LedgerController::class, 'exportCsv'])->name('ledger.export')->middleware('role:treasurer');

    // Meetings
    Route::resource('meetings', MeetingController::class);
    Route::post('/meetings/{meeting}/check-in', [MeetingController::class, 'checkIn'])->name('meetings.check-in');
    Route::post('/meetings/{meeting}/attendance', [MeetingController::class, 'markAttendance'])->name('meetings.attendance');
    Route::post('/meetings/{meeting}/minutes', [MeetingController::class, 'saveMinutes'])->name('meetings.minutes');
    Route::get('/meetings/{meeting}/export-pdf', [MeetingController::class, 'exportPdf'])->name('meetings.export-pdf')->middleware('role:secretary,chairperson');
    Route::post('/meetings/{meeting}/agenda', [MeetingController::class, 'addAgendaItem'])->name('meetings.agenda.add');
    Route::put('/meetings/agenda/{agendaItem}', [MeetingController::class, 'updateAgendaItem'])->name('meetings.agenda.update');
    Route::delete('/meetings/agenda/{agendaItem}', [MeetingController::class, 'removeAgendaItem'])->name('meetings.agenda.remove');
    Route::post('/meetings/{meeting}/tasks', [MeetingController::class, 'addActionTask'])->name('meetings.tasks.add');
    Route::put('/meetings/tasks/{task}', [MeetingController::class, 'updateActionTask'])->name('meetings.tasks.update');
    Route::delete('/meetings/tasks/{task}', [MeetingController::class, 'removeActionTask'])->name('meetings.tasks.remove');

    // Audit
    Route::get('/audit-logs', [AuditController::class, 'index'])->name('audit.index')->middleware('role:chairperson');
    Route::get('/audit-logs/{auditLog}', [AuditController::class, 'show'])->name('audit.show')->middleware('role:chairperson');
    Route::get('/audit-logs/export/csv', [AuditController::class, 'exportCsv'])->name('audit.export')->middleware('role:chairperson');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/dropdown', [NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::post('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences');

    // Fines
    Route::get('/fines', [FineController::class, 'index'])->name('fines.index')->middleware('role:treasurer,secretary,member,chairperson');
    Route::post('/fines', [FineController::class, 'store'])->name('fines.store')->middleware('role:treasurer');
    Route::post('/fines/{fine}/pay', [FineController::class, 'markAsPaid'])->name('fines.pay')->middleware('role:treasurer');
    Route::get('/fines/export/excel', [FineController::class, 'exportExcel'])->name('fines.export.excel')->middleware('role:treasurer,secretary');

    // Members (non-admin)
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/export/excel', [MemberController::class, 'exportExcel'])->name('members.export.excel');
    Route::get('/members/{user}', [MemberController::class, 'show'])->name('members.show');

    // Repayments
    Route::get('/repayments', [RepaymentController::class, 'index'])->name('repayments.index');
    Route::get('/repayments/export/csv', [RepaymentController::class, 'exportCsv'])->name('repayments.export');
    Route::get('/repayments/export/excel', [RepaymentController::class, 'exportExcel'])->name('repayments.export.excel');
    Route::get('/repayments/select-loan', [RepaymentController::class, 'selectLoan'])->name('repayments.select-loan')->middleware('role:treasurer');

    // Social Fund
    Route::get('/social-fund', [SocialFundController::class, 'index'])->name('social-fund.index')->middleware('role:treasurer,secretary,member,chairperson');
    Route::get('/social-fund/export/csv', [SocialFundController::class, 'exportCsv'])->name('social-fund.export')->middleware('role:treasurer');

    // Social Fund Disbursements
    Route::prefix('social-fund/disbursements')->group(function () {
        Route::get('/', [SocialFundDisbursementController::class, 'index'])->name('social-fund.disbursements.index');
        Route::get('/pending', [SocialFundDisbursementController::class, 'pending'])->name('social-fund.disbursements.pending')->middleware('role:chairperson');
        Route::get('/create', [SocialFundDisbursementController::class, 'create'])->name('social-fund.disbursements.create');
        Route::post('/', [SocialFundDisbursementController::class, 'store'])->name('social-fund.disbursements.store');
        Route::get('/{disbursement}', [SocialFundDisbursementController::class, 'show'])->name('social-fund.disbursements.show');
        Route::post('/{disbursement}/approve', [SocialFundDisbursementController::class, 'approve'])->name('social-fund.disbursements.approve')->middleware('role:chairperson');
        Route::post('/{disbursement}/disburse', [SocialFundDisbursementController::class, 'disburse'])->name('social-fund.disbursements.disburse')->middleware('role:treasurer');
        Route::post('/{disbursement}/reject', [SocialFundDisbursementController::class, 'reject'])->name('social-fund.disbursements.reject')->middleware('role:chairperson');
    });

    // Member Statement
    Route::get('/my-statement', [MemberController::class, 'statement'])->name('member.statement');
    Route::get('/members/{user}/passbook-pdf', [MemberController::class, 'exportPassbookPdf'])->name('members.passbook-pdf');

    // Group Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/typing', [ChatController::class, 'typing'])->name('chat.typing');
    Route::get('/chat/fetch', [ChatController::class, 'fetch'])->name('chat.fetch');
    Route::post('/chat/{message}/react', [ChatController::class, 'react'])->name('chat.react');

    // Personal Chat (inbox)
    Route::get('/inbox', [PersonalChatController::class, 'inbox'])->name('personal-chat.inbox');
    Route::get('/inbox/members/search', [PersonalChatController::class, 'members'])->name('personal-chat.members');
    Route::get('/inbox/{conversationId}', [PersonalChatController::class, 'show'])->name('personal-chat.show');
    Route::post('/inbox/{conversationId}', [PersonalChatController::class, 'store'])->name('personal-chat.store');
    Route::get('/inbox/{conversationId}/fetch', [PersonalChatController::class, 'fetch'])->name('personal-chat.fetch');
    Route::get('/chat/start/{otherUserId}', [PersonalChatController::class, 'startWith'])->name('personal-chat.start');

    // Notices — all roles can view; only secretary/chairperson can manage
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::get('/notices/create', [NoticeController::class, 'create'])->name('notices.create')->middleware('role:secretary,chairperson');
    Route::post('/notices', [NoticeController::class, 'store'])->name('notices.store')->middleware('role:secretary,chairperson');
    Route::get('/notices/{notice}', [NoticeController::class, 'show'])->name('notices.show');
    Route::get('/notices/{notice}/edit', [NoticeController::class, 'edit'])->name('notices.edit')->middleware('role:secretary,chairperson');
    Route::put('/notices/{notice}', [NoticeController::class, 'update'])->name('notices.update')->middleware('role:secretary,chairperson');
    Route::delete('/notices/{notice}', [NoticeController::class, 'destroy'])->name('notices.destroy')->middleware('role:secretary,chairperson');

    // Reports
    Route::prefix('reports')->middleware('role:treasurer,chairperson,secretary')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/group-statement', [ReportController::class, 'groupStatement'])->name('reports.group-statement');
        Route::get('/group-statement/csv', [ReportController::class, 'groupStatementCsv'])->name('reports.group-statement.csv');
        Route::get('/member-statement', [ReportController::class, 'memberStatement'])->name('reports.member-statement');
        Route::get('/member-statement/csv', [ReportController::class, 'memberStatementCsv'])->name('reports.member-statement.csv');
        Route::get('/loan-report', [ReportController::class, 'loanReport'])->name('reports.loan-report');
        Route::get('/loan-report/csv', [ReportController::class, 'loanReportCsv'])->name('reports.loan-report.csv');
        Route::get('/overdue-repayments', [ReportController::class, 'overdueRepayments'])->name('reports.overdue-repayments');
        Route::get('/overdue-repayments/csv', [ReportController::class, 'overdueRepaymentsCsv'])->name('reports.overdue-repayments.csv');
        Route::get('/fines-report', [ReportController::class, 'finesReport'])->name('reports.fines-report');
        Route::get('/fines-report/csv', [ReportController::class, 'finesReportCsv'])->name('reports.fines-report.csv');
        Route::get('/attendance-report', [ReportController::class, 'attendanceReport'])->name('reports.attendance-report');
        Route::get('/attendance-report/csv', [ReportController::class, 'attendanceReportCsv'])->name('reports.attendance-report.csv');
        Route::get('/group-statement/html', [ReportController::class, 'groupStatementHtml'])->name('reports.group-statement.html');
        Route::get('/loan-report/html', [ReportController::class, 'loanReportHtml'])->name('reports.loan-report.html');
        Route::get('/loan-aging', [ReportController::class, 'loanAging'])->name('reports.loan-aging');
        Route::get('/loan-aging/csv', [ReportController::class, 'loanAgingCsv'])->name('reports.loan-aging.csv');
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
        Route::get('/financial-statement', [ReportController::class, 'financialStatement'])->name('reports.financial-statement');
        Route::get('/member-passbook', [ReportController::class, 'memberPassbook'])->name('reports.member-passbook');
    });

    // Dividends
    Route::prefix('dividends')->middleware('role:treasurer')->group(function () {
        Route::get('/', [DividendController::class, 'index'])->name('dividends.index');
        Route::post('/calculate', [DividendController::class, 'calculate'])->name('dividends.calculate');
        Route::post('/distribute', [DividendController::class, 'distribute'])->name('dividends.distribute');
    });

    // Withdrawals
    Route::prefix('withdrawals')->group(function () {
        Route::get('/', [WithdrawalController::class, 'index'])->name('withdrawals.index')->middleware('role:member');
        Route::post('/process', [WithdrawalController::class, 'process'])->name('withdrawals.process')->middleware('role:member');
        Route::get('/requests', [WithdrawalRequestController::class, 'index'])->name('withdrawals.requests.index');
        Route::post('/requests', [WithdrawalRequestController::class, 'store'])->name('withdrawals.requests.store')->middleware('role:member');
        Route::post('/requests/{withdrawalRequest}/approve', [WithdrawalRequestController::class, 'approve'])->name('withdrawals.requests.approve')->middleware('role:chairperson');
        Route::post('/requests/{withdrawalRequest}/reject', [WithdrawalRequestController::class, 'reject'])->name('withdrawals.requests.reject')->middleware('role:chairperson');
    });

    // Savings Goals
    Route::resource('savings-goals', SavingsGoalController::class)->except(['show']);

    // Lipa Namba
    Route::prefix('lipa-namba')->group(function () {
        Route::get('/', [LipaNambaController::class, 'index'])->name('lipa-namba.index');
        Route::get('/create', [LipaNambaController::class, 'create'])->name('lipa-namba.create')->middleware('role:treasurer');
        Route::post('/', [LipaNambaController::class, 'store'])->name('lipa-namba.store')->middleware('role:treasurer');
        Route::delete('/{lipaNambaPayment}', [LipaNambaController::class, 'destroy'])->name('lipa-namba.destroy')->middleware('role:treasurer');
    });
});

// QR Check-in (no auth required — user may scan before logging in)
Route::get('/meeting-checkin/{token}', [MeetingCheckinController::class, 'show'])->name('meetings.qr-checkin');
