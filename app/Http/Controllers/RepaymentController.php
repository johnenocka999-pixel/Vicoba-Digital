<?php

namespace App\Http\Controllers;

use App\Exports\RepaymentsExport;
use App\Models\Loan;
use App\Models\LoanRepayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RepaymentController extends Controller
{
    public function selectLoan()
    {
        $groupId = defaultGroupId();
        $activeLoans = Loan::with('user')
            ->where('group_id', $groupId)
            ->whereIn('status', ['active'])
            ->latest()
            ->get();

        return view('repayments.select-loan', compact('activeLoans'));
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $dateFrom = $request->input('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->input('date_to', now()->format('Y-m-d'));
        $search = $request->input('search');

        $repayments = LoanRepayment::with('loan.user', 'loan.group')
            ->whereHas('loan', fn ($q) => $q->where('group_id', $groupId))
            ->when(! $user->hasRole('treasurer') || $request->mine, fn ($q) => $q->whereHas('loan', fn ($q) => $q->where('user_id', $user->id)))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('loan.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(20);

        $loanFilter = (! $user->hasRole('treasurer') || $request->mine)
            ? fn ($q) => $q->where('user_id', $user->id)
            : fn ($q) => $q->where('group_id', $groupId);

        $totalRepaid = $repayments->sum('amount');
        $todayRepayments = LoanRepayment::whereHas('loan', $loanFilter)
            ->whereDate('payment_date', today())->sum('amount');
        $monthRepayments = LoanRepayment::whereHas('loan', $loanFilter)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)->sum('amount');
        $repaymentCount = LoanRepayment::whereHas('loan', $loanFilter)->count();

        return view('repayments.index', compact(
            'repayments', 'dateFrom', 'dateTo', 'search',
            'totalRepaid', 'todayRepayments', 'monthRepayments', 'repaymentCount'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();

        $repayments = LoanRepayment::with('loan.user', 'loan.group')
            ->whereHas('loan', fn ($q) => $q->where('group_id', $groupId))
            ->when(! $user->hasRole('treasurer') || $request->mine, fn ($q) => $q->whereHas('loan', fn ($q) => $q->where('user_id', $user->id)))
            ->latest()
            ->get();

        $csv = "Date,Member,Loan ID,Amount,Notes\n";
        foreach ($repayments as $r) {
            $memberName = $r->loan?->user?->name ?? 'Unknown';
            $notes = str_replace('"', '""', $r->notes ?? '');
            $csv .= "{$r->payment_date->format('Y-m-d')},\"{$memberName}\",{$r->loan_id},{$r->amount},\"{$notes}\"\n";
        }

        return response($csv, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="repayments.csv"');
    }

    public function exportExcel(Request $request)
    {
        $groupId = defaultGroupId();

        return Excel::download(new RepaymentsExport($groupId, $request->mine), 'repayments.xlsx');
    }
}
