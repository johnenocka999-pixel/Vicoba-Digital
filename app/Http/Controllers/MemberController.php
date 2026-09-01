<?php

namespace App\Http\Controllers;

use App\Exports\MembersExport;
use App\Models\Attendance;
use App\Models\Contribution;
use App\Models\Fine;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\SavingsGoal;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();

        $query = User::with(['roles', 'groups', 'groupMembers' => fn ($q) => $q->where('status', 'active')]);

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
            });
        }
        if ($status = $request->status) {
            if ($status === 'active') {
                $query->whereHas('groupMembers', fn ($q) => $q->where('status', 'active'));
            } elseif ($status === 'inactive') {
                $query->whereDoesntHave('groupMembers', fn ($q) => $q->where('status', 'active'));
            }
        }
        if ($groupId) {
            $query->whereHas('groups', fn ($q) => $q->where('group_id', $groupId));
        }
        $members = $query->paginate(15);

        $totalMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();
        $activeMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();
        $membersWithLoans = GroupMember::where('group_id', $groupId)->where('status', 'active')->whereHas('user.loans', fn ($q) => $q->whereIn('status', ['active', 'approved']))->count();

        return view('members.index', compact('members', 'totalMembers', 'activeMembers', 'membersWithLoans'));
    }

    public function show(User $user)
    {
        $authUser = auth()->user();
        if ($authUser->hasRole('member') && $user->id !== $authUser->id) {
            abort(403);
        }
        $user->load(['roles', 'groups', 'groupMembers']);

        $contributions = Contribution::where('user_id', $user->id)->latest()->take(20)->get();
        $socialFund = Contribution::where('user_id', $user->id)->where('type', 'social_fund')->latest()->take(10)->get();
        $loans = Loan::where('user_id', $user->id)->with('repayments', 'approvedBy', 'schedules')->latest()->get();
        $fines = Fine::where('user_id', $user->id)->latest()->get();
        $attendances = Attendance::where('user_id', $user->id)->with('meeting')->latest()->take(15)->get();

        $totalSavings = $contributions->where('status', 'confirmed')->sum('amount');
        $socialFundTotal = $socialFund->sum('amount');
        $activeLoanBalance = $loans->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $unpaidFines = $fines->where('status', 'pending')->sum('amount');
        $lastContributionDate = $contributions->first()?->transaction_date;

        return view('members.show', compact(
            'user', 'contributions', 'socialFund', 'loans', 'fines', 'attendances',
            'totalSavings', 'socialFundTotal', 'activeLoanBalance', 'unpaidFines', 'lastContributionDate'
        ));
    }

    public function statement()
    {
        $user = Auth::user();
        $user->load(['roles', 'groups']);

        $contributions = Contribution::where('user_id', $user->id)->latest()->paginate(20);
        $socialFund = Contribution::where('user_id', $user->id)->where('type', 'social_fund')->sum('amount');
        $totalSavings = Contribution::where('user_id', $user->id)->where('type', 'weekly')->where('status', 'confirmed')->sum('amount');
        $loans = Loan::where('user_id', $user->id)->with('repayments')->latest()->get();
        $activeLoanBalance = $loans->whereIn('status', ['active', 'approved'])->sum(fn ($l) => max(0, $l->total_payable - $l->repayments->sum('amount')));
        $unpaidFines = Fine::where('user_id', $user->id)->where('status', 'pending')->sum('amount');
        $totalRepaid = LoanRepayment::whereHas('loan', fn ($q) => $q->where('user_id', $user->id))->sum('amount');

        return view('members.statement', compact(
            'user', 'contributions', 'socialFund', 'totalSavings',
            'loans', 'activeLoanBalance', 'unpaidFines', 'totalRepaid'
        ));
    }

    public function exportExcel()
    {
        $groupId = defaultGroupId();

        return Excel::download(new MembersExport($groupId), 'members.xlsx');
    }

    public function exportPassbookPdf(User $user)
    {
        $authUser = auth()->user();
        if ($authUser->hasRole('member') && $user->id !== $authUser->id) {
            abort(403);
        }

        $user->load(['groups']);

        $contributions = Contribution::where('user_id', $user->id)->orderBy('transaction_date', 'desc')->get();
        $loans = Loan::where('user_id', $user->id)->with('repayments')->orderBy('created_at', 'desc')->get();
        $repayments = LoanRepayment::whereHas('loan', fn ($q) => $q->where('user_id', $user->id))->with('loan')->orderBy('payment_date', 'desc')->get();
        $fines = Fine::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        $savingsGoals = SavingsGoal::where('user_id', $user->id)->get();

        $totalContributions = $contributions->where('status', 'confirmed')->sum('amount');
        $weeklyContributions = $contributions->where('type', 'weekly')->where('status', 'confirmed')->sum('amount');
        $socialFundTotal = $contributions->where('type', 'social_fund')->where('status', 'confirmed')->sum('amount');
        $activeLoanBalance = $loans->whereIn('status', ['active', 'approved'])->sum(fn ($l) => max(0, $l->total_payable - $l->repayments->sum('amount')));
        $totalLoanDisbursed = $loans->whereIn('status', ['active', 'approved', 'completed', 'repaid'])->sum('amount');
        $unpaidFines = $fines->where('status', 'pending')->sum('amount');
        $totalRepaid = $repayments->sum('amount');

        $group = defaultGroup();

        $transactions = collect();
        foreach ($contributions as $c) {
            $transactions->push([
                'date' => $c->transaction_date ?? $c->created_at,
                'description' => 'Contribution — '.ucfirst(str_replace('_', ' ', $c->type)),
                'type' => 'Contribution',
                'amount' => $c->amount,
                'status' => $c->status,
            ]);
        }
        foreach ($loans as $l) {
            if (in_array($l->status, ['active', 'approved', 'disbursed'])) {
                $transactions->push([
                    'date' => $l->disbursed_at ?? $l->approved_at ?? $l->created_at,
                    'description' => 'Loan Disbursement — '.($l->purpose ?? "Loan #{$l->id}"),
                    'type' => 'Loan',
                    'amount' => $l->amount,
                    'status' => $l->status,
                ]);
            }
        }
        foreach ($repayments as $r) {
            $transactions->push([
                'date' => $r->payment_date ?? $r->created_at,
                'description' => 'Loan Repayment — '.($r->loan->purpose ?? "Loan #{$r->loan_id}"),
                'type' => 'Repayment',
                'amount' => $r->amount,
                'status' => 'completed',
            ]);
        }
        foreach ($fines as $f) {
            $transactions->push([
                'date' => $f->created_at,
                'description' => 'Fine — '.($f->reason ?? ucfirst(str_replace('_', ' ', $f->type))),
                'type' => 'Fine',
                'amount' => $f->amount,
                'status' => $f->status,
            ]);
        }
        $transactions = $transactions->sortBy('date')->values();

        $balance = 0;
        $transactions = $transactions->map(function ($tx) use (&$balance) {
            if (in_array($tx['type'], ['Contribution', 'Repayment'])) {
                $balance += $tx['amount'];
            } else {
                $balance -= $tx['amount'];
            }
            $tx['balance'] = $balance;
            return $tx;
        });

        $pdf = Pdf::loadView('members.passbook-pdf', compact(
            'user', 'group', 'contributions', 'loans', 'repayments', 'fines', 'savingsGoals',
            'totalContributions', 'weeklyContributions', 'socialFundTotal',
            'activeLoanBalance', 'totalLoanDisbursed', 'unpaidFines', 'totalRepaid',
            'transactions'
        ));

        return $pdf->download("passbook-{$user->name}-".now()->format('Y-m-d').'.pdf');
    }
}
