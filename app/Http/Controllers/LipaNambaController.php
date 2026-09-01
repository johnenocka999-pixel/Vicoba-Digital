<?php

namespace App\Http\Controllers;

use App\Models\LipaNambaPayment;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class LipaNambaController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService,
    ) {}

    public function index()
    {
        $groupId = defaultGroupId();
        $payments = LipaNambaPayment::with('user')
            ->where('group_id', $groupId)
            ->latest()
            ->paginate(15);

        $total = LipaNambaPayment::where('group_id', $groupId)
            ->sum('amount');

        return view('lipa-namba.index', compact('payments', 'total'));
    }

    public function create()
    {
        $group = defaultGroup();
        $members = $group ? $group->members->pluck('user.name', 'user_id')->toArray() : [];

        return view('lipa-namba.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
            'paid_at' => 'required|date',
        ]);

        $payment = LipaNambaPayment::create(array_merge($validated, ['group_id' => defaultGroupId()]));

        $this->auditService->log('CREATE', 'LipaNambaPayment', $payment->id, 'Lipa Namba payment recorded');

        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'treasurer',
            __('messages.notif_lipa_namba_recorded'),
            __('messages.notif_lipa_namba_recorded_msg', ['amount' => number_format($validated['amount']), 'name' => User::find($validated['user_id'])?->name ?? 'Unknown']),
            'info'
        );

        $this->notificationService->notifyUser(
            $validated['user_id'],
            __('messages.notif_lipa_namba_recorded'),
            __('messages.notif_lipa_namba_recorded_msg_payer', ['amount' => number_format($validated['amount'])]),
            'success'
        );

        return redirect()->route('lipa-namba.index')->with('success', __('messages.lipa_namba_payment_recorded'));
    }

    public function destroy(LipaNambaPayment $lipaNambaPayment)
    {
        $paymentAmount = $lipaNambaPayment->amount;
        $payerName = $lipaNambaPayment->user?->name ?? 'Unknown';
        $lipaNambaPayment->delete();

        $this->auditService->log('DELETE', 'LipaNambaPayment', $lipaNambaPayment->id, 'Lipa Namba payment deleted');

        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'treasurer',
            __('messages.notif_lipa_namba_deleted'),
            __('messages.notif_lipa_namba_deleted_msg', ['amount' => $paymentAmount, 'name' => $payerName]),
            'warning'
        );

        return redirect()->route('lipa-namba.index')->with('success', __('messages.lipa_namba_payment_deleted'));
    }
}
