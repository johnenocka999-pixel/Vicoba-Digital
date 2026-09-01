<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Fine;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Models\WithdrawalRequest;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalRequestController extends Controller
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

        if ($user->hasRole('chairperson')) {
            $pendingRequests = WithdrawalRequest::where('group_id', $groupId)
                ->where('status', 'pending')->with('user')->latest()->get();
            $allRequests = WithdrawalRequest::where('group_id', $groupId)
                ->with('user')->latest()->paginate(20);
        } else {
            $pendingRequests = collect();
            $allRequests = WithdrawalRequest::where('user_id', $user->id)
                ->where('group_id', $groupId)->latest()->paginate(20);
        }

        return view('withdrawals.requests', compact('pendingRequests', 'allRequests'));
    }

    public function store(Request $request)
    {
        $groupId = defaultGroupId();
        $user = Auth::user();
        $membership = GroupMember::where('group_id', $groupId)->where('user_id', $user->id)->first();
        if (! $membership || $membership->status !== 'active') {
            return back()->with('error', __('messages.error_not_active_member'));
        }

        $savings = Contribution::where('group_id', $groupId)->where('user_id', $user->id)->where('status', 'confirmed')->sum('amount');
        $loans = Loan::where('group_id', $groupId)->where('user_id', $user->id)->whereIn('status', ['active', 'approved'])->sum('total_payable');
        $unpaidFines = Fine::where('group_id', $groupId)->where('user_id', $user->id)->where('status', 'pending')->sum('amount');
        $socialFund = Contribution::where('group_id', $groupId)->where('user_id', $user->id)->where('type', 'social_fund')->where('status', 'confirmed')->sum('amount');
        $netPayable = $savings - ($loans + $unpaidFines + $socialFund);

        if ($netPayable <= 0) {
            return back()->with('error', __('messages.error_outstanding_loan_balance'));
        }

        $existing = WithdrawalRequest::where('user_id', $user->id)->where('group_id', $groupId)->where('status', 'pending')->first();
        if ($existing) {
            return back()->with('error', __('messages.error_pending_withdrawal_exists'));
        }

        WithdrawalRequest::create([
            'group_id' => $groupId,
            'user_id' => $user->id,
            'amount' => $netPayable,
            'notes' => $request->notes,
        ]);

        $this->notificationService->notifyGroupRole($groupId, 'chairperson',
            __('messages.notif_withdrawal_request'), __('messages.notif_withdrawal_request_msg', ['name' => $user->name, 'amount' => $netPayable]), 'info', null, null, 'withdrawal');
        $this->notificationService->notifyGroupRole($groupId, 'treasurer',
            __('messages.notif_withdrawal_request'), __('messages.notif_withdrawal_request_treasurer', ['name' => $user->name, 'amount' => $netPayable]), 'info', null, null, 'withdrawal');

        return redirect()->route('withdrawals.requests.index')->with('success', __('messages.withdrawal_requested'));
    }

    public function approve(WithdrawalRequest $withdrawalRequest)
    {
        $this->authorize('approve', $withdrawalRequest);
        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', __('messages.error_request_already_processed'));
        }

        try {
            DB::transaction(function () use ($withdrawalRequest) {
                $membership = GroupMember::where('group_id', $withdrawalRequest->group_id)
                    ->where('user_id', $withdrawalRequest->user_id)->first();
                if (! $membership) {
                    throw new \RuntimeException('Membership not found');
                }

                $this->ledgerService->recordWithdrawal(
                    $withdrawalRequest->group_id,
                    $withdrawalRequest->user_id,
                    $withdrawalRequest->amount,
                    $membership->id
                );

                $membership->update(['status' => 'inactive']);
                $withdrawalRequest->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);

                $this->auditService->log('APPROVE', 'WithdrawalRequest', $withdrawalRequest->id,
                    "Withdrawal request #{$withdrawalRequest->id} approved");
                $this->notificationService->notifyUser($withdrawalRequest->user_id,
                    __('messages.notif_withdrawal_approved'),
                    __('messages.notif_withdrawal_approved_msg', ['amount' => $withdrawalRequest->amount]), 'success');
                $this->notificationService->notifyGroup(
                    $withdrawalRequest->group_id,
                    __('messages.notif_withdrawal_approved_group'),
                    __('messages.notif_withdrawal_approved_group_msg', ['name' => $withdrawalRequest->user->name, 'amount' => number_format($withdrawalRequest->amount)]),
                    'success',
                    null,
                    null,
                    null,
                    $withdrawalRequest->user_id
                );
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('withdrawals.requests.index')->with('success', __('messages.withdrawal_approved'));
    }

    public function reject(Request $request, WithdrawalRequest $withdrawalRequest)
    {
        $this->authorize('approve', $withdrawalRequest);
        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', __('messages.error_request_already_processed'));
        }

        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $withdrawalRequest->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        $this->auditService->log('REJECT', 'WithdrawalRequest', $withdrawalRequest->id,
            "Withdrawal request #{$withdrawalRequest->id} rejected: {$request->rejection_reason}");
        $this->notificationService->notifyUser($withdrawalRequest->user_id,
            __('messages.notif_withdrawal_rejected'),
            __('messages.notif_withdrawal_rejected_msg', ['reason' => $request->rejection_reason]), 'error');
        $this->notificationService->notifyGroup(
            $withdrawalRequest->group_id,
            __('messages.notif_withdrawal_rejected_group'),
            __('messages.notif_withdrawal_rejected_group_msg', ['name' => $withdrawalRequest->user->name]),
            'warning',
            null,
            null,
            null,
            $withdrawalRequest->user_id
        );

        return redirect()->route('withdrawals.requests.index')->with('success', __('messages.withdrawal_rejected'));
    }
}
