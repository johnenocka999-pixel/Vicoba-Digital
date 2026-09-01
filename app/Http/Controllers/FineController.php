<?php

namespace App\Http\Controllers;

use App\Exports\FinesExport;
use App\Models\Fine;
use App\Models\GroupMember;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class FineController extends Controller
{
    public function __construct(
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Fine::with('user', 'group');
        $baseQuery = Fine::query();
        if (! $user->hasRole('treasurer') || $request->mine) {
            $query->where('user_id', $user->id);
            $baseQuery->where('user_id', $user->id);
        } elseif ($groupId = defaultGroupId()) {
            $query->where('group_id', $groupId);
            $baseQuery->where('group_id', $groupId);
        }
        if ($search = $request->search) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        $fines = $query->latest()->paginate(15);

        $allFines = $baseQuery->get();
        $totalOutstanding = $allFines->where('status', 'pending')->sum('amount');
        $finesThisMonth = $allFines->where('created_at', '>=', now()->startOfMonth())->sum('amount');
        $unpaidCount = $allFines->where('status', 'pending')->count();
        $membersWithFines = $allFines->where('status', 'pending')->pluck('user_id')->unique()->count();

        $members = GroupMember::where('group_id', defaultGroupId())
            ->where('status', 'active')
            ->with('user')
            ->get();

        return view('fines.index', compact('fines', 'members', 'totalOutstanding', 'finesThisMonth', 'unpaidCount', 'membersWithFines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:late_contribution,missed_meeting,late_loan',
            'amount' => 'required|numeric|min:1',
            'reason' => 'nullable|string|max:500',
        ]);
        $groupId = defaultGroupId();
        $fine = Fine::create([
            'group_id' => $groupId,
            'user_id' => $validated['user_id'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);
        $this->ledgerService->recordFine($groupId, $validated['user_id'], $validated['amount'], $fine->id);
        $this->auditService->log('CREATE', 'Fine', $fine->id, "Fine of {$validated['amount']} applied", [], $fine->toArray());
        $this->notificationService->notifyUser($validated['user_id'], __('messages.notif_fine_applied'), __('messages.notif_fine_applied_msg', ['amount' => number_format($validated['amount']), 'reason' => $validated['reason'] ?? '']), 'warning', 'Fine', $fine->id);

        $finedUser = \App\Models\User::find($validated['user_id']);
        $this->notificationService->notifyGroup(
            $groupId,
            __('messages.notif_fine_applied_group'),
            __('messages.notif_fine_applied_group_msg', ['name' => $finedUser->name ?? __('messages.unknown'), 'amount' => number_format($validated['amount']), 'reason' => $validated['reason'] ?? '']),
            'warning',
            'Fine',
            $fine->id,
            null,
            $validated['user_id']
        );

        return back()->with('success', __('messages.fine_applied'));
    }

    public function markAsPaid(Fine $fine)
    {
        $fine->update(['status' => 'paid', 'paid_at' => now()]);
        $this->auditService->log('UPDATE', 'Fine', $fine->id, "Fine {$fine->id} marked as paid");
        $this->notificationService->notifyUser($fine->user_id, __('messages.notif_fine_paid'), __('messages.notif_fine_paid_msg', ['amount' => number_format($fine->amount)]), 'success', 'Fine', $fine->id);
        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'treasurer',
            __('messages.notif_fine_payment_received'),
            __('messages.notif_fine_payment_received_msg', ['name' => Auth::user()->name, 'amount' => number_format($fine->amount)]),
            'success'
        );
        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'chairperson',
            __('messages.notif_fine_payment_received'),
            __('messages.notif_fine_payment_received_msg', ['name' => Auth::user()->name, 'amount' => number_format($fine->amount)]),
            'success'
        );
        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_fine_paid_group'),
            __('messages.notif_fine_paid_group_msg', ['name' => Auth::user()->name, 'amount' => number_format($fine->amount)]),
            'success',
            'Fine',
            $fine->id,
            null,
            $fine->user_id
        );

        return back()->with('success', __('messages.fine_marked_paid'));
    }

    public function exportExcel(Request $request)
    {
        $groupId = defaultGroupId();

        return Excel::download(new FinesExport($groupId, $request->mine), 'fines.xlsx');
    }
}
