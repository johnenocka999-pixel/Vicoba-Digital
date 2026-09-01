<?php

namespace App\Http\Controllers;

use App\Exports\LoansExport;
use App\Http\Requests\StoreLoanRequest;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\LoanGuarantor;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\LoanService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LoanController extends Controller
{
    public function __construct(
        protected LoanService $loanService,
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $query = Loan::with('user', 'repayments', 'group');
        if ($groupId) {
            $query->where('group_id', $groupId);
        }
        if (! $user->hasRole('treasurer') || $request->mine) {
            $query->where('user_id', $user->id);
        }
        if ($search = $request->search) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        $loans = $query->latest()->paginate(15);

        $kpiQuery = Loan::where('group_id', $groupId);
        if (! $user->hasRole('treasurer') || $request->mine) {
            $kpiQuery->where('user_id', $user->id);
        }
        $activeLoans = (clone $kpiQuery)->where('status', 'active')->count();
        $pendingCount = (clone $kpiQuery)->where('status', 'pending')->count();
        $outstanding = (clone $kpiQuery)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $overdue = (clone $kpiQuery)->where('status', 'active')
            ->whereHas('schedules', fn ($q) => $q->whereIn('status', ['pending', 'partial'])->where('due_date', '<', now()))
            ->count();

        return view('loans.index', compact('loans', 'activeLoans', 'pendingCount', 'outstanding', 'overdue'));
    }

    public function create()
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $maxLoanAmount = $user->getMaxLoanAmount($groupId);
        $members = GroupMember::where('group_id', $groupId)
            ->where('user_id', '!=', $user->id)
            ->where('status', 'active')
            ->with('user')
            ->get()
            ->pluck('user');

        $membership = GroupMember::where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        $isEligible = false;
        $weeksRemaining = 0;
        $eligibleAt = null;
        $weeksElapsed = 0;

        if ($membership && $membership->activated_at) {
            $activatedAt = Carbon::parse($membership->activated_at);
            $eligibleAt = $activatedAt->copy()->addWeeks(4);
            $weeksElapsed = (int) $activatedAt->diffInWeeks(now());
            if ($weeksElapsed >= 4) {
                $isEligible = true;
            } else {
                $weeksRemaining = 4 - $weeksElapsed;
            }
        }

        $hasActiveLoan = Loan::where('user_id', $user->id)
            ->whereIn('status', ['active', 'approved'])
            ->exists();

        return view('loans.create', compact(
            'maxLoanAmount', 'members', 'isEligible', 'weeksRemaining',
            'eligibleAt', 'weeksElapsed', 'hasActiveLoan'
        ));
    }

    public function store(StoreLoanRequest $request)
    {
        $validated = $request->validated();
        $group = defaultGroup();
        $loan = $this->loanService->applyForLoan(
            defaultGroupId(),
            Auth::id(),
            $validated['amount'],
            $validated['purpose'],
            $group->interest_rate,
            $validated['duration_weeks'] ?? 4,
        );

        foreach ($validated['guarantor_ids'] as $gid) {
            $loan->guarantors()->create([
                'user_id' => $gid,
                'guaranteed_amount' => $validated['amount'],
                'status' => 'pending',
            ]);
            $this->notificationService->notifyUser(
                $gid,
                __('messages.guarantor_request_title'),
                __('messages.guarantor_request_message', ['amount' => number_format($validated['amount']), 'borrower' => Auth::user()->name]),
                'warning',
                'Loan',
                $loan->id,
            );
        }

        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'chairperson',
            __('messages.notif_loan_application_group'),
            __('messages.notif_loan_application_group_msg', ['name' => Auth::user()->name, 'amount' => number_format($validated['amount'])]),
            'info',
            'Loan',
            $loan->id,
            'loan'
        );
        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'treasurer',
            __('messages.notif_loan_application_group'),
            __('messages.notif_loan_application_group_msg', ['name' => Auth::user()->name, 'amount' => number_format($validated['amount'])]),
            'info',
            'Loan',
            $loan->id,
            'loan'
        );

        return redirect()->route('loans.index')->with('success', __('messages.loan_submitted'));
    }

    public function show(Loan $loan)
    {
        $loan->load('user', 'group', 'repayments.recordedBy', 'approvedBy', 'disbursedBy', 'schedules', 'guarantors.user');

        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $maxLoanAmount = Auth::user()->getMaxLoanAmount(defaultGroupId());
        $members = GroupMember::where('group_id', defaultGroupId())
            ->where('user_id', '!=', Auth::id())
            ->where('status', 'active')
            ->with('user')
            ->get()
            ->pluck('user');

        return view('loans.create', compact('loan', 'maxLoanAmount', 'members'));
    }

    public function update(Request $request, Loan $loan)
    {
        $old = $loan->toArray();
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'purpose' => 'required|string|max:500',
        ]);
        $loan->update($validated);
        $this->auditService->log('UPDATE', 'Loan', $loan->id, "Loan #{$loan->id} updated", $old, $loan->fresh()->toArray());

        $this->notificationService->notifyUser(
            $loan->user_id,
            __('messages.notif_loan_updated'),
            __('messages.notif_loan_updated_msg', ['id' => $loan->id, 'purpose' => $loan->purpose]),
            'info',
            'Loan',
            $loan->id,
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_loan_updated_group'),
            __('messages.notif_loan_updated_group_msg', ['name' => $loan->user->name]),
            'info',
            'Loan',
            $loan->id,
            null,
            $loan->user_id
        );

        return redirect()->route('loans.index')->with('success', __('messages.loan_updated'));
    }

    public function destroy(Loan $loan)
    {
        $borrowerId = $loan->user_id;
        $loanAmount = $loan->amount;
        $this->ledgerService->reverseEntry('Loan', $loan->id, 'Loan #'.$loan->id.' deleted — reversed');
        $this->auditService->log('DELETE', 'Loan', $loan->id, "Loan #{$loan->id} deleted", $loan->toArray(), []);
        $loan->delete();

        $this->notificationService->notifyUser(
            $borrowerId,
            __('messages.notif_loan_deleted'),
            __('messages.notif_loan_deleted_msg', ['amount' => number_format($loanAmount)]),
            'warning',
            'Loan',
            $loan->id,
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_loan_deleted_group'),
            __('messages.notif_loan_deleted_group_msg', ['amount' => number_format($loanAmount), 'name' => \App\Models\User::find($borrowerId)->name ?? __('messages.unknown')]),
            'warning',
            'Loan',
            $loan->id,
            null,
            $borrowerId
        );

        return redirect()->route('loans.index')->with('success', __('messages.loan_deleted'));
    }

    public function respondGuarantor(Request $request, Loan $loan, LoanGuarantor $guarantor)
    {
        if ($guarantor->loan_id !== $loan->id || $guarantor->user_id !== Auth::id()) {
            abort(403);
        }
        if ($guarantor->status !== 'pending') {
            return back()->with('error', __('messages.guarantor_already_responded'));
        }
        $validated = $request->validate(['status' => 'required|in:approved,rejected']);
        $guarantor->update([
            'status' => $validated['status'],
            'responded_at' => now(),
        ]);

        $borrower = $loan->user;
        if ($borrower) {
            $statusText = $validated['status'] === 'approved' ? 'accepted' : 'declined';
            $this->notificationService->notifyUser(
                $loan->user_id,
                __('messages.guarantor_'.$validated['status'].'_title'),
                __('messages.notif_guarantor_'.$validated['status'].'_msg', ['name' => Auth::user()->name, 'id' => $loan->id]),
                $validated['status'] === 'approved' ? 'success' : 'warning',
                'Loan',
                $loan->id,
            );
        }

        $loan->load('guarantors');
        $totalGuarantors = $loan->guarantors->count();
        $approvedCount = $loan->guarantors->where('status', 'approved')->count();
        $rejectedCount = $loan->guarantors->where('status', 'rejected')->count();
        $pendingCount = $totalGuarantors - $approvedCount - $rejectedCount;

        $chairpersonTitle = __('messages.guarantor_response_notify_chairperson_title');
        if ($rejectedCount > 0) {
            $remainingStatus = __('messages.loan_rejected');
        } elseif ($pendingCount > 0) {
            $remainingStatus = $pendingCount.' '. __('messages.days').' '.__('messages.pending');
        } else {
            $remainingStatus = __('messages.loan_ready_for_approval_message', [
                'borrower' => $loan->user->name,
                'amount' => number_format($loan->amount),
            ]);
        }
        $chairpersonMessage = __('messages.guarantor_response_notify_chairperson_message', [
            'name' => Auth::user()->name,
            'status' => $validated['status'] === 'approved' ? 'approved' : 'rejected',
            'amount' => number_format($loan->amount),
            'remaining_status' => $remainingStatus,
        ]);

        $this->notificationService->notifyGroupRole(
            $loan->group_id,
            'chairperson',
            $chairpersonTitle,
            $chairpersonMessage,
            $rejectedCount > 0 ? 'warning' : ($pendingCount > 0 ? 'info' : 'success'),
            'Loan',
            $loan->id
        );

        return back()->with('success', $validated['status'] === 'approved'
            ? __('messages.guarantor_approved')
            : __('messages.guarantor_rejected'));
    }

    public function guarantorRequests()
    {
        $userId = Auth::id();

        $pendingRequests = LoanGuarantor::where('user_id', $userId)
            ->where('status', 'pending')
            ->with('loan.user', 'loan.guarantors.user')
            ->latest()
            ->get();

        $pastRequests = LoanGuarantor::where('user_id', $userId)
            ->where('status', '!=', 'pending')
            ->with('loan.user')
            ->latest()
            ->get();

        return view('loans.guarantor-requests', compact('pendingRequests', 'pastRequests'));
    }

    private function authorizeLoan(Loan $loan): void
    {
        // All authenticated members can view all loans (transparency)
    }

    public function approve(Request $request, Loan $loan)
    {
        $validated = $request->validate(['reason' => 'nullable|string|max:500']);
        try {
            $this->loanService->approveLoan($loan->id, Auth::id(), $validated['reason'] ?? null);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.loan_approved'));
    }

    public function reject(Request $request, Loan $loan)
    {
        $validated = $request->validate(['reason' => 'nullable|string|max:500']);
        $this->loanService->rejectLoan($loan->id, Auth::id(), $validated['reason'] ?? null);

        return back()->with('success', __('messages.loan_rejected'));
    }

    public function disburse(Request $request, Loan $loan)
    {
        $user = Auth::user();
        if (! $user->hasRole('treasurer') && ! $user->hasRole('chairperson')) {
            abort(403);
        }
        $this->loanService->disburseLoan($loan->id, Auth::id());

        return redirect()->route('loans.index')->with('success', __('messages.loan_disbursed'));
    }

    public function createRepayment(Loan $loan)
    {
        $loan->load('user', 'repayments');
        $totalPaid = $loan->repayments->sum('amount');
        $remaining = max(0, $loan->total_payable - $totalPaid);

        return view('repayments.create', compact('loan', 'remaining', 'totalPaid'));
    }

    public function repay(Request $request, Loan $loan)
    {
        $user = Auth::user();
        if (! $user->hasRole('treasurer') && ! $user->hasRole('chairperson')) {
            abort(403);
        }
        $remaining = (float) $loan->total_payable - (float) $loan->repayments()->sum('amount');
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:'.$remaining,
            'notes' => 'nullable|string|max:500',
        ]);
        if ($validated['amount'] > $remaining) {
            return back()->with('error', __('messages.error_repayment_exceeds'));
        }
        $loan = $this->loanService->processRepayment($loan->id, $validated['amount'], $validated['notes'] ?? null, Auth::id());

        return back()->with('success', __('messages.repayment_recorded'));
    }

    public function pending()
    {
        $groupId = defaultGroupId();
        $loans = $groupId ? $this->loanService->getPendingLoans($groupId) : collect();

        return view('loans.pending', compact('loans'));
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $query = Loan::with('user', 'group');
        if ($request->mine) {
            $query->where('user_id', $user->id);
        } elseif ($user->hasRole('member')) {
            $query->where('user_id', $user->id);
        } elseif (! $user->hasRole('chairperson')) {
            $query->where('group_id', defaultGroupId());
        }
        $loans = $query->latest()->get();
        $csv = "Date,Member,Amount,Total Payable,Purpose,Status\n";
        foreach ($loans as $l) {
            $csv .= "{$l->created_at->format('d M Y')},\"{$this->sanitizeCsv($l->user->name)}\",{$l->amount},{$l->total_payable},\"{$this->sanitizeCsv($l->purpose)}\",{$l->status}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="loans.csv"');
    }

    public function exportExcel(Request $request)
    {
        $groupId = defaultGroupId();

        return Excel::download(new LoansExport($groupId, $request->mine), 'loans.xlsx');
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
