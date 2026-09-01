<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\JoinRequest;
use App\Models\LipaNambaPayment;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JoinRequestController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $groupId = defaultGroupId();
        $pendingRequests = JoinRequest::with('user')
            ->where('group_id', $groupId)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $allRequests = JoinRequest::with('user', 'approvedBy', 'rejectedBy')
            ->where('group_id', $groupId)
            ->latest()
            ->paginate(20);

        $totalPending = $pendingRequests->count();

        return view('admin.join-requests.index', compact('pendingRequests', 'allRequests', 'totalPending'));
    }

    public function show(JoinRequest $joinRequest)
    {
        $joinRequest->load('user', 'payment', 'approvedBy', 'rejectedBy');

        return view('admin.join-requests.show', compact('joinRequest'));
    }

    public function approve(JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $group = Group::find($joinRequest->group_id);
        if (! $group) {
            return back()->with('error', 'Group not found.');
        }

        $membership = GroupMember::where('group_id', $joinRequest->group_id)
            ->where('user_id', $joinRequest->user_id)
            ->first();

        if (! $membership) {
            return back()->with('error', 'Membership record not found.');
        }

        $group->loadCount('groupMembers');
        if ($group->group_members_count >= $group->max_members) {
            return back()->with('error', 'Group has reached maximum member capacity ('.$group->max_members.').');
        }

        $registrationFee = $group->registration_fee ?? 100000;

        DB::transaction(function () use ($joinRequest, $group, $registrationFee, $membership) {
            $joinRequest->update([
                'status' => 'completed',
                'registration_fee' => $registrationFee,
                'backpay_amount' => 0,
                'total_amount' => $registrationFee,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $membership->update(['status' => 'active']);

            $this->notificationService->notifyUser(
                $joinRequest->user_id,
                __('messages.notif_membership_approved'),
                __('messages.notif_membership_approved_msg', ['group' => $group->name]),
                'success',
                'JoinRequest',
                $joinRequest->id
            );

            $this->notificationService->notifyGroupRole(
                $joinRequest->group_id,
                'treasurer',
                __('messages.notif_new_member_activated'),
                __('messages.notif_new_member_activated_msg', ['name' => $joinRequest->user->name]),
                'info'
            );

            $this->notificationService->notifyGroup(
                $joinRequest->group_id,
                __('messages.notif_new_member_group'),
                __('messages.notif_new_member_group_msg', ['name' => $joinRequest->user->name]),
                'info',
                'JoinRequest',
                $joinRequest->id,
                null,
                $joinRequest->user_id
            );

            $this->auditService->log('APPROVE', 'JoinRequest', $joinRequest->id, "Join request for {$joinRequest->user->name} approved and activated");
        });

        return redirect()->route('admin.join-requests.index')->with('success', 'Join request approved. Member is now active.');
    }

    public function confirmPayment(Request $request, JoinRequest $joinRequest)
    {
        if (! in_array($joinRequest->status, ['pending', 'approved'])) {
            return back()->with('error', 'Request cannot accept payment in its current status.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'paid_at' => 'required|date',
        ]);

        $payment = DB::transaction(function () use ($validated, $joinRequest) {
            $payment = LipaNambaPayment::create([
                'user_id' => $joinRequest->user_id,
                'amount' => $validated['amount'],
                'reference' => $validated['reference'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'notes' => 'Registration fee payment for join request #'.$joinRequest->id,
                'paid_at' => $validated['paid_at'],
            ]);

            if ($validated['amount'] >= $joinRequest->total_amount) {
                $joinRequest->update([
                    'payment_id' => $payment->id,
                    'status' => 'completed',
                ]);

                $membership = GroupMember::where('group_id', $joinRequest->group_id)
                    ->where('user_id', $joinRequest->user_id)
                    ->first();

                if ($membership) {
            $membership->update(['status' => 'active', 'activated_at' => now()]);
                }

                $this->notificationService->notifyUser(
                    $joinRequest->user_id,
                    __('messages.notif_membership_active'),
                    __('messages.notif_membership_active_msg', ['group' => $group->name]),
                    'success'
                );

                $this->notificationService->notifyGroupRole(
                    $joinRequest->group_id,
                    'chairperson',
                    __('messages.notif_new_member_activated'),
                    __('messages.notif_new_member_activated_msg', ['name' => $joinRequest->user->name]),
                    'info'
                );
            } else {
                $joinRequest->update(['payment_id' => $payment->id]);

                $this->notificationService->notifyUser(
                    $joinRequest->user_id,
                    __('messages.notif_payment_received'),
                    __('messages.notif_payment_received_msg', ['amount' => $validated['amount'], 'remaining' => $joinRequest->total_amount - $validated['amount']]),
                    'info'
                );
            }

            $this->auditService->log('CREATE', 'LipaNambaPayment', $payment->id, 'Registration fee payment recorded for join request #'.$joinRequest->id);

            return $payment;
        });

        if ($joinRequest->fresh()->status === 'completed') {
            return redirect()->route('admin.join-requests.index')
                ->with('success', 'Payment confirmed and membership activated successfully.');
        }

        return redirect()->route('admin.join-requests.show', $joinRequest)
            ->with('success', 'Payment recorded. Remaining balance needs to be settled.');
    }

    public function submitPayment(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        if ($joinRequest->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'paid_at' => 'required|date',
        ]);

        $payment = LipaNambaPayment::create([
            'user_id' => $joinRequest->user_id,
            'amount' => $validated['amount'],
            'reference' => $validated['reference'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'notes' => 'Self-submitted payment for join request #'.$joinRequest->id,
            'paid_at' => $validated['paid_at'],
        ]);

        $joinRequest->update(['payment_id' => $payment->id]);

        $this->notificationService->notifyGroupRole(
            $joinRequest->group_id,
            'chairperson',
            __('messages.notif_payment_received_join'),
            __('messages.notif_payment_received_join_msg', ['name' => $joinRequest->user->name, 'amount' => $validated['amount'], 'remaining' => $joinRequest->total_amount - $validated['amount']]),
            'info'
        );

        $this->notificationService->notifyGroupRole(
            $joinRequest->group_id,
            'treasurer',
            __('messages.notif_payment_submitted'),
            __('messages.notif_payment_submitted_msg', ['name' => $joinRequest->user->name, 'amount' => $validated['amount'], 'ref' => $validated['reference']]),
            'info'
        );

        $this->auditService->log('CREATE', 'LipaNambaPayment', $payment->id, "Self-submitted payment for join request #{$joinRequest->id}");

        return redirect()->route('membership.pending')->with('success', 'Payment details submitted. The chairperson will review and activate your membership.');
    }

    public function reject(Request $request, JoinRequest $joinRequest)
    {
        if ($joinRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $joinRequest->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $membership = GroupMember::where('group_id', $joinRequest->group_id)
            ->where('user_id', $joinRequest->user_id)
            ->first();

        if ($membership) {
            $membership->update(['status' => 'inactive']);
        }

        $this->notificationService->notifyUser(
            $joinRequest->user_id,
            __('messages.notif_membership_rejected'),
            __('messages.notif_membership_rejected_msg', ['reason' => $validated['rejection_reason']]),
            'error'
        );

        $this->auditService->log('REJECT', 'JoinRequest', $joinRequest->id, "Join request rejected: {$validated['rejection_reason']}");

        return redirect()->route('admin.join-requests.index')->with('success', 'Join request rejected.');
    }

    public function pendingPage()
    {
        $user = Auth::user();
        $group = Group::find(defaultGroupId());

        $joinRequest = $user ? JoinRequest::where('user_id', $user->id)
            ->where('group_id', defaultGroupId())
            ->latest()
            ->first() : null;

        return view('auth.pending', compact('user', 'joinRequest', 'group'));
    }
}
