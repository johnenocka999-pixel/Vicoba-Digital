<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Fine;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\TransactionLedger;
use App\Models\WithdrawalRequest;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function __construct(
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $user = Auth::user();
        $groupId = defaultGroupId();
        $withdrawals = TransactionLedger::where('user_id', $user->id)
            ->where('type', 'withdrawal')->latest()->get();
        $pendingCount = WithdrawalRequest::where('user_id', $user->id)
            ->where('group_id', $groupId)
            ->where('status', 'pending')
            ->count();
        $approvedCount = $withdrawals->count();
        $totalWithdrawn = $withdrawals->sum('amount');

        $totalSavings = Contribution::where('group_id', $groupId)->where('user_id', $user->id)->where('status', 'confirmed')->sum('amount');
        $totalLoans = Loan::where('group_id', $groupId)->where('user_id', $user->id)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $netAvailable = max(0, $totalSavings - $totalLoans);

        return view('withdrawals.index', compact('withdrawals', 'pendingCount', 'approvedCount', 'totalWithdrawn', 'netAvailable'));
    }

    public function process(Request $request)
    {
        $groupId = defaultGroupId();
        $user = Auth::user();
        $membership = GroupMember::where('group_id', $groupId)->where('user_id', $user->id)->first();
        if (! $membership) {
            return back()->with('error', __('messages.error_not_group_member'));
        }

        $savings = Contribution::where('group_id', $groupId)->where('user_id', $user->id)->where('status', 'confirmed')->sum('amount');
        $loans = Loan::where('group_id', $groupId)->where('user_id', $user->id)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $unpaidFines = Fine::where('group_id', $groupId)->where('user_id', $user->id)->where('status', 'pending')->sum('amount');
        $socialFund = Contribution::where('group_id', $groupId)->where('user_id', $user->id)->where('type', 'social_fund')->where('status', 'confirmed')->sum('amount');
        $deductions = $loans + $unpaidFines + $socialFund;
        $netPayable = $savings - $deductions;

        if ($netPayable < 0) {
            return back()->with('error', __('messages.error_outstanding_loan_balance'));
        }

        try {
            DB::transaction(function () use ($user, $membership, $groupId, $netPayable) {
                if ($netPayable > 0) {
                    $this->ledgerService->recordWithdrawal(
                        $groupId, $user->id, $netPayable, $membership->id
                    );
                }
                $membership->update(['status' => 'inactive']);
                $this->auditService->log('UPDATE', 'GroupMember', $membership->id, "Member {$user->name} withdrew from group");
                $this->notificationService->notifyUser($user->id, __('messages.notif_withdrawal_processed'),
                    __('messages.notif_withdrawal_processed_msg', ['amount' => $netPayable]), 'info');
                $this->notificationService->notifyGroupRole(
                    $groupId,
                    'chairperson',
                    __('messages.notif_member_withdrawal'),
                    __('messages.notif_member_withdrawal_msg', ['name' => $user->name, 'amount' => number_format($netPayable)]),
                    'warning'
                );
                $this->notificationService->notifyGroup(
                    $groupId,
                    __('messages.notif_member_withdrawal_group'),
                    __('messages.notif_member_withdrawal_group_msg', ['name' => $user->name]),
                    'warning',
                    null,
                    null,
                    null,
                    $user->id
                );
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', __('messages.error_insufficient_group_balance'));
        }

        return redirect()->route('dashboard')->with('success', __('messages.withdrawal_processed', ['amount' => format_currency($netPayable)]));
    }
}
