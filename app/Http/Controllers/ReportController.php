<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Meeting;
use App\Models\TransactionLedger;
use App\Models\User;
use App\Repositories\LedgerRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(
        protected LedgerRepository $ledgerRepository
    ) {}

    public function index()
    {
        $user = Auth::user();
        $users = $user->hasRole('chairperson') ? User::all() : collect([$user]);

        return view('reports.index', compact('users'));
    }

    public function groupStatement(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $from = $request->date_from ?? $group->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');

        $transactions = TransactionLedger::where('group_id', $group->id)
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->with('user')->orderBy('id', 'desc')->get();

        $balance = $this->ledgerRepository->getGroupBalance($group->id);
        $totalIn = $transactions->where('direction', 'IN')->sum('amount');
        $totalOut = $transactions->where('direction', 'OUT')->sum('amount');

        $pdf = Pdf::loadView('reports.group-statement', compact(
            'group', 'transactions', 'balance', 'totalIn', 'totalOut', 'from', 'to'
        ));

        return $pdf->download("group-statement-{$group->name}-{$to}.pdf");
    }

    public function groupStatementCsv(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $from = $request->date_from ?? $group->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');
        $transactions = TransactionLedger::where('group_id', $group->id)
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->with('user')->orderBy('id', 'desc')->get();
        $csv = "Date,Type,Description,Amount,Direction,Balance\n";
        foreach ($transactions as $t) {
            $csv .= "\"{$t->created_at->format('d/m/Y H:i')}\",\"{$this->sanitizeCsv($t->type)}\",\"{$this->sanitizeCsv($t->description)}\",{$t->amount},{$t->direction},{$t->balance_after}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"group-statement-{$group->name}-{$to}.csv\"");
    }

    public function memberStatement(Request $request)
    {
        $userId = $request->user_id ?? Auth::id();
        $user = User::findOrFail($userId);
        $from = $request->date_from ?? $user->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');

        $contributions = Contribution::where('user_id', $userId)
            ->where('group_id', defaultGroupId())
            ->whereBetween('transaction_date', [$from, $to])
            ->with('group')->latest()->get();

        $loans = Loan::where('user_id', $userId)
            ->with('repayments')->get();

        $totalSaved = $contributions->where('status', 'confirmed')->sum('amount');
        $activeLoans = $loans->whereIn('status', ['active', 'approved'])->sum('amount');

        $pdf = Pdf::loadView('reports.member-statement', compact(
            'user', 'contributions', 'loans', 'totalSaved', 'activeLoans', 'from', 'to'
        ));

        return $pdf->download("member-statement-{$user->name}-{$to}.pdf");
    }

    public function memberStatementCsv(Request $request)
    {
        $user = User::findOrFail($request->user_id ?? Auth::id());
        $from = $request->date_from ?? $user->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');
        $contributions = Contribution::where('user_id', $user->id)
            ->where('group_id', defaultGroupId())
            ->whereBetween('transaction_date', [$from, $to])->with('group')->get();
        $csv = "Date,Group,Type,Amount,Status\n";
        foreach ($contributions as $c) {
            $csv .= "\"{$c->transaction_date->format('d/m/Y')}\",\"{$this->sanitizeCsv($c->group->name)}\",\"{$this->sanitizeCsv($c->type)}\",{$c->amount},{$c->status}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"member-statement-{$user->name}-{$to}.csv\"");
    }

    public function loanReport(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $loans = Loan::where('group_id', $group->id)->with('user', 'repayments')->get();
        $totalLoaned = $loans->sum('amount');
        $totalRepaid = $loans->flatMap->repayments->sum('amount');
        $outstanding = $loans->whereIn('status', ['active', 'approved'])->sum('total_payable');

        $pdf = Pdf::loadView('reports.loan-report', compact(
            'group', 'loans', 'totalLoaned', 'totalRepaid', 'outstanding'
        ));

        return $pdf->download("loan-report-{$group->name}.pdf");
    }

    public function overdueRepaymentsCsv(Request $request)
    {
        $loans = Loan::whereIn('status', ['active'])
            ->where('group_id', defaultGroupId())
            ->with('user', 'repayments')
            ->get()
            ->filter(fn ($l) => $l->repayments->sum('amount') < $l->total_payable);

        $csv = "Member,Group,Amount Loaned,Total Payable,Amount Paid,Outstanding\n";
        foreach ($loans as $l) {
            $paid = $l->repayments->sum('amount');
            $groupName = $l->group->name ?? '';
            $csv .= "\"{$this->sanitizeCsv($l->user->name)}\",\"{$this->sanitizeCsv($groupName)}\",{$l->amount},{$l->total_payable},{$paid},".((float) $l->total_payable - (float) $paid)."\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="overdue-repayments.csv"');
    }

    public function finesReportCsv(Request $request)
    {
        $query = Fine::with('user', 'group')->where('group_id', defaultGroupId())
            ->when($request->status, fn ($q) => $q->where('status', $request->status));

        $fines = $query->latest()->get();
        $csv = "Member,Group,Type,Reason,Amount,Status,Issued Date,Paid Date\n";
        foreach ($fines as $f) {
            $groupName = $f->group->name ?? '';
            $csv .= "\"{$this->sanitizeCsv($f->user->name)}\",\"{$this->sanitizeCsv($groupName)}\",{$f->type},\"{$this->sanitizeCsv($f->reason)}\",{$f->amount},{$f->status},\"{$f->created_at->format('d/m/Y')}\",\"".($f->paid_at ? $f->paid_at->format('d/m/Y') : '')."\"\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="fines-report.csv"');
    }

    public function overdueRepayments(Request $request)
    {
        $groupId = defaultGroupId();
        $dateFrom = $request->date_from ?? now()->subMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        $loans = Loan::whereIn('status', ['active'])
            ->where('group_id', $groupId)
            ->with('user', 'repayments', 'schedules', 'group')
            ->get()
            ->filter(fn ($l) => $l->schedules->contains(fn ($s) =>
                $s->due_date && now()->greaterThan($s->due_date) && in_array($s->status, ['pending', 'partial'])
            ));

        $totalOverdue = $loans->count();
        $totalOutstanding = $loans->sum(fn ($l) => $l->total_payable - $l->repayments->sum('amount'));
        $totalLoaned = $loans->sum('amount');

        return view('reports.overdue-repayments', compact('loans', 'totalOverdue', 'totalOutstanding', 'totalLoaned', 'dateFrom', 'dateTo'));
    }

    public function finesReport(Request $request)
    {
        $groupId = defaultGroupId();
        $query = Fine::with('user', 'group')->where('group_id', $groupId)
            ->when($request->status, fn ($q) => $q->where('status', $request->status));
        $totalPending = (clone $query)->where('status', 'pending')->sum('amount');
        $totalPaid = (clone $query)->where('status', 'paid')->sum('amount');
        $totalFines = (clone $query)->sum('amount');
        $fines = $query->latest()->get();

        return view('reports.fines-report', compact('fines', 'totalPending', 'totalPaid', 'totalFines'));
    }

    public function attendanceReport(Request $request)
    {
        $groupId = defaultGroupId();
        $from = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');

        $meetings = Meeting::with('attendances.user')
            ->where('group_id', $groupId)
            ->whereBetween('meeting_date', [$from, $to])
            ->latest('meeting_date')->get();

        $members = User::whereHas('groupMembers', fn ($q) => $q->where('status', 'active'))
            ->whereHas('groups', fn ($q) => $q->where('group_id', $groupId))
            ->get();

        $totalMeetings = $meetings->count();
        $totalMembers = $members->count();
        $attendanceStats = [];
        foreach ($members as $member) {
            $present = $late = $absent = 0;
            foreach ($meetings as $meeting) {
                $att = $meeting->attendances->firstWhere('user_id', $member->id);
                match ($att?->status) {
                    'present' => $present++,
                    'late' => $late++,
                    default => $absent++,
                };
            }
            $attendanceStats[] = ['member' => $member, 'present' => $present, 'late' => $late, 'absent' => $absent];
        }

        return view('reports.attendance-report', compact('meetings', 'members', 'totalMeetings', 'totalMembers', 'attendanceStats', 'from', 'to'));
    }

    public function loanReportCsv(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $loans = Loan::where('group_id', $group->id)->with('user', 'repayments')->get();
        $csv = "Member,Amount,Total Payable,Paid,Balance,Status\n";
        foreach ($loans as $l) {
            $paid = $l->repayments->sum('amount');
            $csv .= "\"{$this->sanitizeCsv($l->user->name)}\",{$l->amount},{$l->total_payable},{$paid},".((float) $l->total_payable - (float) $paid).",{$l->status}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"loan-report-{$group->name}.csv\"");
    }

    public function attendanceReportCsv(Request $request)
    {
        $groupId = defaultGroupId();
        $from = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');

        $meetings = Meeting::with('attendances.user')
            ->where('group_id', $groupId)
            ->whereBetween('meeting_date', [$from, $to])
            ->latest('meeting_date')->get();

        $members = User::whereHas('groupMembers', fn ($q) => $q->where('status', 'active'))
            ->whereHas('groups', fn ($q) => $q->where('group_id', $groupId))
            ->get();

        $csv = "Member,Present,Late,Absent,Total,Rate\n";
        foreach ($members as $member) {
            $present = $late = $absent = 0;
            foreach ($meetings as $meeting) {
                $att = $meeting->attendances->firstWhere('user_id', $member->id);
                match ($att?->status) {
                    'present' => $present++,
                    'late' => $late++,
                    default => $absent++,
                };
            }
            $total = $meetings->count();
            $rate = $total > 0 ? round(($present + $late) / $total * 100, 1) : 0;
            $csv .= "\"{$this->sanitizeCsv($member->name)}\",{$present},{$late},{$absent},{$total},{$rate}%\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="attendance-report.csv"');
    }

    public function groupStatementHtml(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $from = $request->date_from ?? $group->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');
        $transactions = TransactionLedger::where('group_id', $group->id)
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->with('user')->orderBy('id', 'desc')->get();
        $balance = $this->ledgerRepository->getGroupBalance($group->id);
        $totalIn = $transactions->where('direction', 'IN')->sum('amount');
        $totalOut = $transactions->where('direction', 'OUT')->sum('amount');

        return view('reports.group-statement-html', compact('group', 'transactions', 'balance', 'totalIn', 'totalOut', 'from', 'to'));
    }

    public function loanReportHtml(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $loans = Loan::where('group_id', $group->id)->with('user', 'repayments')->get();
        $totalLoaned = $loans->sum('amount');
        $totalRepaid = $loans->flatMap->repayments->sum('amount');
        $outstanding = $loans->whereIn('status', ['active', 'approved'])->sum('total_payable');

        return view('reports.loan-report-html', compact('group', 'loans', 'totalLoaned', 'totalRepaid', 'outstanding'));
    }

    public function loanAging(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $loans = Loan::where('group_id', $group->id)->whereIn('status', ['active', 'overdue'])
            ->with('user', 'repayments', 'schedules')->get();
        $agingBuckets = ['current' => [], '30' => [], '60' => [], '90' => []];
        foreach ($loans as $loan) {
            $overdueDays = 0;
            foreach ($loan->schedules as $schedule) {
                if ($schedule->due_date && $schedule->due_date->isPast() && in_array($schedule->status, ['pending', 'partial'])) {
                    $days = $schedule->due_date->diffInDays(now());
                    $overdueDays = max($overdueDays, $days);
                }
            }
            if ($overdueDays >= 90) {
                $agingBuckets['90'][] = $loan;
            } elseif ($overdueDays >= 60) {
                $agingBuckets['60'][] = $loan;
            } elseif ($overdueDays >= 30) {
                $agingBuckets['30'][] = $loan;
            } else {
                $agingBuckets['current'][] = $loan;
            }
        }

        return view('reports.loan-aging', compact('group', 'agingBuckets', 'loans'));
    }

    public function loanAgingCsv(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $loans = Loan::where('group_id', $group->id)->whereIn('status', ['active', 'overdue'])
            ->with('user', 'repayments', 'schedules')->get();
        $csv = "Member,Amount,Outstanding,Days Overdue,Bucket\n";
        foreach ($loans as $loan) {
            $overdueDays = 0;
            foreach ($loan->schedules as $schedule) {
                if ($schedule->due_date && $schedule->due_date->isPast() && in_array($schedule->status, ['pending', 'partial'])) {
                    $days = $schedule->due_date->diffInDays(now());
                    $overdueDays = max($overdueDays, $days);
                }
            }
            $outstanding = $loan->repayments->sum('amount');
            $bucket = $overdueDays >= 90 ? '90+' : ($overdueDays >= 60 ? '60' : ($overdueDays >= 30 ? '30' : 'Current'));
            $csv .= "\"{$this->sanitizeCsv($loan->user->name)}\",{$loan->amount},".((float) $loan->total_payable - (float) $outstanding).",{$overdueDays},{$bucket}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="loan-aging.csv"');
    }

    public function profitLoss(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $from = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');
        $income = Contribution::where('group_id', $group->id)->where('status', 'confirmed')
            ->whereIn('type', ['savings', 'weekly', 'penalty', 'social_fund', 'loan_repayment', 'fine', 'registration'])
            ->whereBetween('transaction_date', [$from, $to])->sum('amount');
        $expenses = TransactionLedger::where('group_id', $group->id)->where('direction', 'OUT')
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])->sum('amount');
        $loansGiven = Loan::where('group_id', $group->id)->whereBetween('created_at', [$from, $to.' 23:59:59'])->sum('amount');
        $dividendsDistributed = TransactionLedger::where('group_id', $group->id)->where('type', 'dividend')
            ->where('direction', 'OUT')->whereBetween('created_at', [$from, $to.' 23:59:59'])->sum('amount');
        $netIncome = $income - $expenses;

        return view('reports.profit-loss', compact('group', 'income', 'expenses', 'loansGiven', 'dividendsDistributed', 'netIncome', 'from', 'to'));
    }

    public function financialStatement(Request $request)
    {
        $group = defaultGroup();
        if (! $group) {
            return back()->with('error', __('messages.error_no_active_group'));
        }
        $totalSavings = Contribution::where('group_id', $group->id)->where('status', 'confirmed')
            ->whereIn('type', ['savings', 'weekly'])->sum('amount');
        $totalSocialFund = Contribution::where('group_id', $group->id)->where('status', 'confirmed')
            ->where('type', 'social_fund')->sum('amount');
        $totalFines = Contribution::where('group_id', $group->id)->where('status', 'confirmed')
            ->where('type', 'fine')->sum('amount');
        $totalPenalties = Contribution::where('group_id', $group->id)->where('status', 'confirmed')
            ->where('type', 'penalty')->sum('amount');
        $outstandingLoans = Loan::where('group_id', $group->id)->whereIn('status', ['active', 'overdue'])
            ->sum('total_payable');
        $cashInHand = TransactionLedger::where('group_id', $group->id)->sum('amount');
        $totalAssets = $outstandingLoans + $cashInHand;
        $memberCount = $group->groupMembers()->where('status', 'active')->count();

        return view('reports.financial-statement', compact(
            'group', 'totalSavings', 'totalSocialFund', 'totalFines', 'totalPenalties',
            'outstandingLoans', 'cashInHand', 'totalAssets', 'memberCount'
        ));
    }

    public function memberPassbook(Request $request)
    {
        $user = User::findOrFail($request->user_id ?? Auth::id());
        $from = $request->date_from ?? $user->created_at->format('Y-m-d');
        $to = $request->date_to ?? now()->format('Y-m-d');
        $groupId = defaultGroupId();
        $contributions = Contribution::where('user_id', $user->id)->where('group_id', $groupId)
            ->whereBetween('transaction_date', [$from, $to])->with('group')->latest()->get();
        $loans = Loan::where('user_id', $user->id)->with('repayments')->get();
        $totalSaved = $contributions->where('status', 'confirmed')->sum('amount');
        $activeLoans = $loans->whereIn('status', ['active', 'approved'])->sum('amount');

        return view('reports.member-passbook', compact('user', 'contributions', 'loans', 'totalSaved', 'activeLoans', 'from', 'to'));
    }

    private function sanitizeCsv(string $value): string
    {
        $value = str_replace('"', '""', $value);
        if (in_array(substr($value, 0, 1), ['=', '+', '-', '@', "\t", "\r"])) {
            $value = "\t".$value;
        }

        return $value;
    }
}
