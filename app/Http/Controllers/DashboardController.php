<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Contribution;
use App\Models\Fine;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\JoinRequest;
use App\Models\Loan;
use App\Models\LoanAmortization;
use App\Models\LoanGuarantor;
use App\Models\LoanRepayment;
use App\Models\Meeting;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __construct(
        protected LedgerRepository $ledgerRepository,
        protected NotificationService $notificationService
    ) {}

    public function redirect()
    {
        $user = Auth::user();
        if ($user->hasRole('treasurer')) {
            return redirect()->route('treasurer.dashboard');
        }
        if ($user->hasRole('chairperson')) {
            return redirect()->route('chairperson.dashboard');
        }
        if ($user->hasRole('secretary')) {
            return redirect()->route('secretary.dashboard');
        }

        return redirect()->route('member.dashboard');
    }

    public function treasurer()
    {
        $groupId = defaultGroupId();
        $userId = Auth::id();
        $stats = [];
        $chartLabels = [];
        $chartData = [];

        if ($groupId) {
            $stats = Cache::remember("dashboard_treasurer_{$groupId}", 60, function () use ($groupId) {
                $aggregates = Contribution::where('group_id', $groupId)->where('status', 'confirmed')
                    ->selectRaw("SUM(CASE WHEN type = 'weekly' THEN amount ELSE 0 END) as total_contributions")
                    ->selectRaw("SUM(CASE WHEN type = 'social_fund' THEN amount ELSE 0 END) as social_fund")
                    ->first();

                $loanAgg = Loan::where('group_id', $groupId)->whereIn('status', ['active', 'approved'])
                    ->selectRaw('COALESCE(SUM(amount), 0) as outstanding_loans, COUNT(*) as active_loan_count')
                    ->first();

                $fineAgg = Fine::where('group_id', $groupId)->where('status', 'pending')
                    ->selectRaw('COALESCE(SUM(amount), 0) as pending_fines, COUNT(DISTINCT user_id) as members_in_arrears')
                    ->first();

                $thisWeekStart = now()->startOfWeek();
                $weeklyAgg = Contribution::where('group_id', $groupId)->where('status', 'confirmed')
                    ->where('transaction_date', '>=', $thisWeekStart)->sum('amount')
                    + LoanRepayment::whereHas('loan', fn ($q) => $q->where('group_id', $groupId))
                        ->where('payment_date', '>=', $thisWeekStart)->sum('amount');

                $repaymentsDue = LoanAmortization::whereHas('loan', fn ($q) => $q->where('group_id', $groupId)->whereIn('status', ['active', 'approved']))
                    ->whereIn('status', ['pending', 'partial'])
                    ->where('due_date', '<', now())->sum('amount');

                $activeMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();

                return [
                    'groupBalance' => $this->ledgerRepository->getGroupBalance($groupId),
                    'totalContributions' => $aggregates->total_contributions ?? 0,
                    'socialFund' => $aggregates->social_fund ?? 0,
                    'outstandingLoans' => $loanAgg->outstanding_loans ?? 0,
                    'activeLoanCount' => $loanAgg->active_loan_count ?? 0,
                    'pendingFines' => $fineAgg->pending_fines ?? 0,
                    'membersInArrears' => $fineAgg->members_in_arrears ?? 0,
                    'weeklyCollections' => $weeklyAgg,
                    'activeMembers' => $activeMembers,
                    'repaymentsDue' => $repaymentsDue,
                ];
            });

            $txns = Cache::remember("dashboard_chart_{$groupId}", 120, function () use ($groupId) {
                return TransactionLedger::where('group_id', $groupId)->orderByDesc('created_at')->get();
            });
            $chartLabels = $txns->groupBy(fn ($t) => $t->created_at->format('d M'))->keys()->take(10)->reverse()->values()->toArray();
            $chartData = $txns->groupBy(fn ($t) => $t->created_at->format('d M'))->map(fn ($g) => $g->last()->balance_after)->values()->take(10)->reverse()->values()->toArray();
        }

        $recentTransactions = $groupId ? $this->ledgerRepository->getByGroup($groupId) : collect();
        $unreadNotifications = $this->notificationService->getUnreadCount(Auth::id());

        $group = $groupId ? Group::find($groupId) : null;
        $personalStats = $this->getPersonalMemberStats($userId, $groupId);

        $outstandingObligations = collect();
        $todayTasks = collect();
        if ($groupId) {
            $pendingFinesList = Fine::where('group_id', $groupId)->where('status', 'pending')->with('user')->get()->map(fn ($f) => [
                'member' => $f->user?->name ?? 'N/A',
                'type' => __('messages.fine'),
                'amount' => $f->amount,
                'due_date' => $f->created_at->format('d M Y'),
                'status' => 'pending',
            ]);
            $outstandingObligations = $pendingFinesList;

            $overdueRepayments = Loan::where('group_id', $groupId)->whereIn('status', ['active', 'approved'])
                ->whereHas('schedules', fn ($q) => $q->whereIn('status', ['pending', 'partial'])->where('due_date', '<', now()))
                ->count();
            $unpaidSocialFund = Contribution::where('group_id', $groupId)->where('type', 'social_fund')->where('status', 'pending')->count();
            if ($overdueRepayments > 0) {
                $todayTasks->push(['task' => __('messages.overdue_repayments_due'), 'count' => $overdueRepayments]);
            }
            if ($unpaidSocialFund > 0) {
                $todayTasks->push(['task' => __('messages.unpaid_social_fund_entries'), 'count' => $unpaidSocialFund]);
            }
            $totalPendingContributions = Contribution::where('group_id', $groupId)->where('status', 'pending')->count();
            if ($totalPendingContributions > 0) {
                $todayTasks->push(['task' => __('messages.pending_contributions'), 'count' => $totalPendingContributions]);
            }
        }

        $groupActivity = $groupId ? $this->getGroupActivity($groupId) : [];

        return view('dashboards.treasurer', compact(
            'stats', 'recentTransactions', 'unreadNotifications', 'chartLabels', 'chartData',
            'outstandingObligations', 'todayTasks', 'group', 'personalStats', 'groupActivity'
        ));
    }

    public function member()
    {
        $user = Auth::user();
        $groupId = defaultGroupId();

        $activeLoan = $groupId ? Loan::where('user_id', $user->id)->whereIn('status', ['active', 'approved'])->first() : null;

        $stats = Cache::remember("dashboard_member_{$user->id}", 60, function () use ($user, $groupId, $activeLoan) {
            $contribAgg = Contribution::where('user_id', $user->id)->where('status', 'confirmed')
                ->selectRaw("SUM(CASE WHEN type = 'weekly' THEN amount ELSE 0 END) as total_saved")
                ->selectRaw("SUM(CASE WHEN type = 'social_fund' THEN amount ELSE 0 END) as social_fund_total")
                ->first();

            $groupContribAgg = $groupId ? Contribution::where('group_id', $groupId)->where('status', 'confirmed')
                ->selectRaw("SUM(CASE WHEN type = 'weekly' THEN amount ELSE 0 END) as group_total")
                ->selectRaw("SUM(CASE WHEN type = 'social_fund' THEN amount ELSE 0 END) as group_social")
                ->first() : null;

            $activeLoanBalance = $activeLoan ? $activeLoan->total_payable - LoanRepayment::where('loan_id', $activeLoan->id)->sum('amount') : 0;
            $repaymentsMade = LoanRepayment::whereHas('loan', fn ($q) => $q->where('user_id', $user->id))->sum('amount');

            $fineAgg = Fine::where('user_id', $user->id)
                ->selectRaw("COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) as pending_fines")
                ->selectRaw("COALESCE(SUM(amount), 0) as total_fines")
                ->first();

            $pendingContributions = Contribution::where('user_id', $user->id)->where('status', 'pending')->sum('amount');
            $amountDue = ($fineAgg->pending_fines ?? 0) + $pendingContributions;

            $contributionsThisWeek = Contribution::where('user_id', $user->id)->where('status', 'confirmed')->where('type', 'weekly')
                ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('amount');

            return [
                'totalSaved' => $contribAgg->total_saved ?? 0,
                'socialFundTotal' => $contribAgg->social_fund_total ?? 0,
                'activeLoanBalance' => $activeLoanBalance,
                'hasActiveLoan' => $activeLoan ? true : false,
                'repaymentsMade' => $repaymentsMade,
                'amountDue' => $amountDue,
                'pendingFines' => $fineAgg->pending_fines ?? 0,
                'totalFines' => $fineAgg->total_fines ?? 0,
                'groupTotalContributions' => $groupContribAgg ? ($groupContribAgg->group_total ?? 0) : 0,
                'groupTotalSocialFund' => $groupContribAgg ? ($groupContribAgg->group_social ?? 0) : 0,
                'contributionsThisWeek' => $contributionsThisWeek,
            ];
        });

        $nextMeeting = $groupId ? Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->orderBy('meeting_date')->first() : null;

        $recentContributions = Contribution::where('user_id', $user->id)->latest()->take(5)->get();
        $notifications = $this->notificationService->getUserNotifications($user->id);
        $unreadNotifications = $this->notificationService->getUnreadCount($user->id);

        $personalActivity = collect();
        $recentContribs = Contribution::where('user_id', $user->id)->latest()->take(5)->get();
        foreach ($recentContribs as $c) {
            $personalActivity->push([
                'description' => $c->type === 'social_fund'
                    ? __('messages.social_fund_contribution_recorded')
                    : __('messages.contribution_recorded'),
                'amount' => $c->amount,
                'time' => $c->transaction_date ? $c->transaction_date->format('d M Y') : $c->created_at->format('d M Y'),
            ]);
        }
        $recentRepayments = LoanRepayment::whereHas('loan', fn ($q) => $q->where('user_id', $user->id))->latest()->take(3)->get();
        foreach ($recentRepayments as $r) {
            $personalActivity->push([
                'description' => __('messages.repayment_recorded'),
                'amount' => $r->amount,
                'time' => $r->payment_date ? $r->payment_date->format('d M Y') : $r->created_at->format('d M Y'),
            ]);
        }
        $personalActivity = $personalActivity->sortByDesc('time')->take(10)->values();

        $financialStatus = [
            'contribution_status' => $stats['totalSaved'] > 0 ? __('messages.paid') : __('messages.unpaid'),
            'social_fund_status' => $stats['socialFundTotal'] > 0 ? __('messages.paid') : __('messages.unpaid'),
            'has_active_loan' => $stats['hasActiveLoan'] ? __('messages.yes') : __('messages.no'),
            'loan_outstanding' => $stats['activeLoanBalance'],
            'unpaid_fines' => $stats['pendingFines'],
            'last_payment_date' => optional(Contribution::where('user_id', $user->id)->latest()->first())->transaction_date?->format('d M Y') ?? 'N/A',
        ];

        $upcomingMeetings = $groupId ? Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->orderBy('meeting_date')->get() : collect();

        $contribs = Contribution::where('user_id', $user->id)->where('status', 'confirmed')->orderByDesc('transaction_date')->get();
        $savingsLabels = $contribs->groupBy(fn ($c) => $c->transaction_date->format('d M'))->keys()->take(10)->reverse()->values()->toArray();
        $savingsData = $contribs->groupBy(fn ($c) => $c->transaction_date->format('d M'))->map(fn ($g) => $g->sum('amount'))->values()->take(10)->reverse()->values()->toArray();

        $groupActivity = $groupId ? $this->getGroupActivity($groupId) : [];

        $pendingGuarantorRequests = LoanGuarantor::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with('loan.user', 'loan.guarantors.user')
            ->get();

        $isOverdue = false;
        $daysOverdue = 0;
        $nextDueDate = null;
        $overdueAmount = 0;
        $loanProgress = 0;

        if ($activeLoan) {
            $totalPaid = LoanRepayment::where('loan_id', $activeLoan->id)->sum('amount');
            $loanProgress = $activeLoan->total_payable > 0 ? round(($totalPaid / $activeLoan->total_payable) * 100) : 0;

            $nextInstallment = LoanAmortization::where('loan_id', $activeLoan->id)
                ->whereIn('status', ['pending', 'partial', 'late'])
                ->orderBy('due_date')
                ->first();

            if ($nextInstallment) {
                $nextDueDate = $nextInstallment->due_date ? \Carbon\Carbon::parse($nextInstallment->due_date) : null;
                if ($nextDueDate && $nextDueDate->isPast()) {
                    $isOverdue = true;
                    $daysOverdue = (int) $nextDueDate->diffInDays(now());
                    $overdueAmount = LoanAmortization::where('loan_id', $activeLoan->id)
                        ->whereIn('status', ['pending', 'partial', 'late'])
                        ->where('due_date', '<', now())
                        ->sum('amount');
                }
            }
        }

        return view('dashboards.member', compact(
            'stats', 'recentContributions', 'notifications', 'unreadNotifications',
            'savingsLabels', 'savingsData', 'personalActivity', 'financialStatus',
            'nextMeeting', 'upcomingMeetings', 'activeLoan', 'groupActivity',
            'pendingGuarantorRequests', 'isOverdue', 'daysOverdue', 'nextDueDate',
            'overdueAmount', 'loanProgress'
        ) + [
            'totalSaved' => $stats['totalSaved'],
            'socialFundTotal' => $stats['socialFundTotal'],
            'activeLoanBalance' => $stats['activeLoanBalance'],
            'repaymentsMade' => $stats['repaymentsMade'],
            'amountDue' => $stats['amountDue'],
            'contributionsThisWeek' => $stats['contributionsThisWeek'],
            'groupTotalContributions' => $stats['groupTotalContributions'],
            'groupTotalSocialFund' => $stats['groupTotalSocialFund'],
        ]);
    }

    public function chairperson()
    {
        $groupId = defaultGroupId();
        $group = $groupId ? Group::find($groupId) : null;
        $pendingLoans = $groupId ? Loan::where('group_id', $groupId)->where('status', 'pending')->with('user')->get() : collect();
        $stats = [];

        if ($groupId) {
            $stats = Cache::remember("dashboard_chair_{$groupId}", 60, function () use ($groupId) {
                $contribAgg = Contribution::where('group_id', $groupId)->where('status', 'confirmed')
                    ->selectRaw("SUM(CASE WHEN type = 'weekly' THEN amount ELSE 0 END) as group_savings")
                    ->selectRaw("SUM(CASE WHEN type = 'social_fund' THEN amount ELSE 0 END) as social_fund")
                    ->first();

                $loanAgg = Loan::where('group_id', $groupId)
                    ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('active','approved') THEN amount ELSE 0 END), 0) as outstanding_balance")
                    ->selectRaw("COUNT(CASE WHEN status IN ('active','approved') THEN 1 END) as active_loans_count")
                    ->selectRaw("COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_approvals_count")
                    ->selectRaw("COUNT(DISTINCT CASE WHEN status IN ('active','approved') THEN user_id END) as members_with_active_loans")
                    ->first();

                $fineAgg = Fine::where('group_id', $groupId)->where('status', 'pending')
                    ->selectRaw('COUNT(*) as overdue_count, COUNT(DISTINCT user_id) as members_with_overdue')
                    ->first();

                $thisWeekStart = now()->startOfWeek();
                $thisWeekContributions = Contribution::where('group_id', $groupId)->where('status', 'confirmed')
                    ->where('transaction_date', '>=', $thisWeekStart)->sum('amount');

                $thisMonthRepayments = LoanRepayment::whereHas('loan', fn ($q) => $q->where('group_id', $groupId))
                    ->where('payment_date', '>=', now()->startOfMonth())->sum('amount');

                $activeMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();

                $overdueLoans = Loan::where('group_id', $groupId)->where('status', 'overdue')->count();

                return [
                    'groupSavings' => $contribAgg->group_savings ?? 0,
                    'socialFund' => $contribAgg->social_fund ?? 0,
                    'activeLoans' => $loanAgg->active_loans_count ?? 0,
                    'outstandingLoanBalance' => $loanAgg->outstanding_balance ?? 0,
                    'pendingApprovals' => $loanAgg->pending_approvals_count ?? 0,
                    'overdueItems' => ($fineAgg->overdue_count ?? 0) + $overdueLoans,
                    'activeMembers' => $activeMembers,
                    'membersWithOverdue' => $fineAgg->members_with_overdue ?? 0,
                    'membersWithActiveLoans' => $loanAgg->members_with_active_loans ?? 0,
                    'thisWeekContributions' => $thisWeekContributions,
                    'thisMonthRepayments' => $thisMonthRepayments,
                    'upcomingMeetings' => Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->count(),
                ];
            });
        }

        $nextMeeting = $groupId ? Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->orderBy('meeting_date')->first() : null;

        $overdueObligations = collect();
        if ($groupId) {
            $pendingFinesList = Fine::where('group_id', $groupId)->where('status', 'pending')->with('user')->get();
            foreach ($pendingFinesList as $f) {
                $overdueObligations->push([
                    'member' => $f->user?->name ?? 'N/A',
                    'type' => __('messages.fine_label'),
                    'amount' => $f->amount,
                    'days_overdue' => $f->created_at->diffInDays(now()),
                    'status' => 'pending',
                ]);
            }
        }

        $businessModels = ['Contribution', 'Loan', 'LoanRepayment', 'Meeting', 'Fine', 'GroupMember'];
        $recentBusinessActivity = AuditLog::whereIn('model_type', array_map(fn ($m) => "App\\Models\\$m", $businessModels))
            ->with('user')->latest()->take(15)->get();

        $unreadNotifications = $this->notificationService->getUnreadCount(Auth::id());
        $thisMonthContributions = $groupId ? Contribution::where('group_id', $groupId)->where('status', 'confirmed')->where('type', 'weekly')
            ->where('transaction_date', '>=', now()->startOfMonth())->sum('amount') : 0;
        $pendingJoinRequests = $groupId ? JoinRequest::where('group_id', $groupId)->where('status', 'pending')->count() : 0;
        $personalStats = $this->getPersonalMemberStats(Auth::id(), $groupId);

        $groupActivity = $groupId ? $this->getGroupActivity($groupId) : [];

        return view('dashboards.chairperson', compact(
            'pendingLoans', 'stats', 'unreadNotifications', 'group', 'nextMeeting',
            'overdueObligations', 'recentBusinessActivity', 'thisMonthContributions',
            'personalStats', 'pendingJoinRequests', 'groupActivity'
        ));
    }

    public function secretary()
    {
        $groupId = defaultGroupId();
        $upcomingMeetings = $groupId ? Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->orderBy('meeting_date')->get() : collect();
        $stats = [];
        $recentAdminActivity = collect();

        if ($groupId) {
            $stats = Cache::remember("dashboard_secretary_{$groupId}", 60, function () use ($groupId) {
                $attAgg = Attendance::whereHas('meeting', fn ($q) => $q->where('group_id', $groupId))
                    ->selectRaw('COUNT(*) as total_att, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as present_att', ['present'])
                    ->first();

                $activeMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();

                $lastMeeting = Meeting::where('group_id', $groupId)->where('status', 'completed')->orderByDesc('meeting_date')->first();
                $lastMeetingAttendance = null;
                $lastMeetingAbsent = 0;
                if ($lastMeeting) {
                    $lastMeetingAttendance = Attendance::where('meeting_id', $lastMeeting->id)->where('status', 'present')->count();
                    $lastMeetingAbsent = Attendance::where('meeting_id', $lastMeeting->id)->where('status', 'absent')->count();
                }

                $pendingMemberActions = User::whereDoesntHave('groupMembers', fn ($q) => $q->where('group_id', $groupId))->count();

                return [
                    'upcomingMeetings' => Meeting::where('group_id', $groupId)->where('meeting_date', '>=', now())->count(),
                    'meetingsHeld' => Meeting::where('group_id', $groupId)->where('status', 'completed')->count(),
                    'totalMembers' => $activeMembers,
                    'attendanceRate' => ($attAgg->total_att ?? 0) > 0 ? round((($attAgg->present_att ?? 0) / ($attAgg->total_att ?? 1)) * 100) : 0,
                    'lastMeetingAttendance' => $lastMeetingAttendance,
                    'lastMeetingAbsent' => $lastMeetingAbsent,
                    'lastMeetingDate' => $lastMeeting?->meeting_date?->format('d M Y'),
                    'pendingMemberActions' => $pendingMemberActions,
                ];
            });

            $logModels = ['GroupMember', 'Meeting', 'Attendance'];
            $recentAdminActivity = AuditLog::whereIn('model_type', array_map(fn ($m) => "App\\Models\\$m", $logModels))
                ->with('user')->latest()->take(15)->get();
        }

        $unreadNotifications = $this->notificationService->getUnreadCount(Auth::id());
        $group = $groupId ? Group::find($groupId) : null;
        $recentMembers = $groupId ? GroupMember::where('group_id', $groupId)->where('status', 'active')->with('user')->latest()->take(5)->get() : collect();
        $personalStats = $this->getPersonalMemberStats(Auth::id(), $groupId);

        $groupActivity = $groupId ? $this->getGroupActivity($groupId) : [];

        return view('dashboards.secretary', compact(
            'upcomingMeetings', 'stats', 'unreadNotifications', 'recentAdminActivity',
            'group', 'recentMembers', 'personalStats', 'groupActivity'
        ));
    }

    private function getGroupActivity(int $groupId): array
    {
        $activity = collect();

        $recentContribs = Contribution::where('group_id', $groupId)->where('status', 'confirmed')
            ->with('user')->latest()->take(5)->get();
        foreach ($recentContribs as $c) {
            $activity->push([
                'type' => 'contribution',
                'description' => ($c->user->name ?? __('messages.someone')) . ' ' . __('messages.made_a_contribution'),
                'amount' => $c->amount,
                'time' => $c->created_at->diffForHumans(),
            ]);
        }

        $recentLoans = Loan::where('group_id', $groupId)->with('user')->latest()->take(3)->get();
        foreach ($recentLoans as $l) {
            $activity->push([
                'type' => 'loan',
                'description' => ($l->user->name ?? __('messages.someone')) . ' ' . __('messages.requested_a_loan'),
                'amount' => $l->amount,
                'time' => $l->created_at->diffForHumans(),
            ]);
        }

        $recentRepayments = LoanRepayment::whereHas('loan', fn ($q) => $q->where('group_id', $groupId))
            ->with('loan.user')->latest()->take(3)->get();
        foreach ($recentRepayments as $r) {
            $activity->push([
                'type' => 'repayment',
                'description' => ($r->loan->user->name ?? __('messages.someone')) . ' ' . __('messages.made_a_repayment'),
                'amount' => $r->amount,
                'time' => $r->created_at->diffForHumans(),
            ]);
        }

        $recentFines = Fine::where('group_id', $groupId)->with('user')->latest()->take(3)->get();
        foreach ($recentFines as $f) {
            $activity->push([
                'type' => 'fine',
                'description' => __('messages.fine_assigned_to') . ' ' . ($f->user->name ?? __('messages.someone')),
                'amount' => $f->amount,
                'time' => $f->created_at->diffForHumans(),
            ]);
        }

        $recentMeetings = Meeting::where('group_id', $groupId)->latest()->take(3)->get();
        foreach ($recentMeetings as $m) {
            $activity->push([
                'type' => 'meeting',
                'description' => __('messages.meeting_scheduled') . ': ' . $m->title,
                'amount' => null,
                'time' => $m->created_at->diffForHumans(),
            ]);
        }

        return $activity->sortByDesc('time')->take(15)->values()->toArray();
    }

    private function getPersonalMemberStats(int $userId, ?int $groupId): array
    {
        $myContributions = Contribution::where('user_id', $userId)->where('status', 'confirmed')->where('type', 'weekly')->sum('amount');
        $mySocialFund = Contribution::where('user_id', $userId)->where('status', 'confirmed')->where('type', 'social_fund')->sum('amount');
        $groupTotalContributions = $groupId ? Contribution::where('group_id', $groupId)->where('status', 'confirmed')->where('type', 'weekly')->sum('amount') : 0;
        $groupTotalSocialFund = $groupId ? Contribution::where('group_id', $groupId)->where('status', 'confirmed')->where('type', 'social_fund')->sum('amount') : 0;
        $activeLoan = Loan::where('user_id', $userId)->whereIn('status', ['active', 'approved'])->first();
        $myLoanBalance = $activeLoan ? $activeLoan->total_payable - LoanRepayment::where('loan_id', $activeLoan->id)->sum('amount') : 0;
        $myRepayments = LoanRepayment::whereHas('loan', fn ($q) => $q->where('user_id', $userId))->sum('amount');
        $contributionsThisWeek = Contribution::where('user_id', $userId)->where('status', 'confirmed')->where('type', 'weekly')
            ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('amount');
        $pendingFines = Fine::where('user_id', $userId)->where('status', 'pending')->sum('amount');

        return [
            'myContributions' => $myContributions,
            'mySocialFund' => $mySocialFund,
            'groupTotalContributions' => $groupTotalContributions,
            'groupTotalSocialFund' => $groupTotalSocialFund,
            'hasActiveLoan' => $activeLoan ? true : false,
            'myLoanBalance' => $myLoanBalance,
            'myRepayments' => $myRepayments,
            'contributionsThisWeek' => $contributionsThisWeek,
            'pendingFines' => $pendingFines,
        ];
    }
}
