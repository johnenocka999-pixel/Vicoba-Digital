<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\SocialFundDisbursement;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SocialFundDisbursementController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $groupId = defaultGroupId();
        $user = Auth::user();

        $query = SocialFundDisbursement::with('user', 'approvedBy', 'disbursedBy', 'rejectedBy')
            ->where('group_id', $groupId);

        $disbursements = $query->latest()->paginate(20);

        $totalCollected = Contribution::where('group_id', $groupId)
            ->where('type', 'social_fund')
            ->where('status', 'confirmed')
            ->sum('amount');

        $totalDisbursed = SocialFundDisbursement::where('group_id', $groupId)
            ->whereIn('status', ['approved', 'disbursed'])
            ->sum('amount');

        $pendingRequests = SocialFundDisbursement::where('group_id', $groupId)
            ->where('status', 'pending')
            ->count();

        $balance = $totalCollected - $totalDisbursed;

        return view('social-fund.disbursements.index', compact(
            'disbursements', 'totalCollected', 'totalDisbursed', 'pendingRequests', 'balance'
        ));
    }

    public function create()
    {
        return view('social-fund.disbursements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'purpose' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'beneficiary' => 'nullable|string|max:255',
        ]);

        $disbursement = SocialFundDisbursement::create([
            'group_id' => defaultGroupId(),
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'],
            'description' => $validated['description'],
            'beneficiary' => $validated['beneficiary'] ?? null,
            'status' => 'pending',
        ]);

        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'chairperson',
            __('messages.notif_social_fund_request'),
            __('messages.notif_social_fund_request_msg', ['name' => Auth::user()->name, 'amount' => $validated['amount'], 'purpose' => $validated['purpose']]),
            'info'
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_social_fund_request_group'),
            __('messages.notif_social_fund_request_group_msg', ['name' => Auth::user()->name, 'amount' => $validated['amount'], 'purpose' => $validated['purpose']]),
            'info',
            'SocialFundDisbursement',
            $disbursement->id,
            'social_fund',
            Auth::id()
        );

        $this->auditService->log('CREATE', 'SocialFundDisbursement', $disbursement->id, 'Social fund disbursement requested');

        return redirect()->route('social-fund.disbursements.index')
            ->with('success', __('messages.social_fund_request_submitted'));
    }

    public function show(SocialFundDisbursement $disbursement)
    {
        $disbursement->load('user', 'approvedBy', 'disbursedBy', 'rejectedBy');

        return view('social-fund.disbursements.show', compact('disbursement'));
    }

    public function pending()
    {
        $groupId = defaultGroupId();

        $pendingDisbursements = SocialFundDisbursement::with('user')
            ->where('group_id', $groupId)
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('social-fund.disbursements.pending', compact('pendingDisbursements'));
    }

    public function approve(SocialFundDisbursement $disbursement)
    {
        if ($disbursement->status !== 'pending') {
            return back()->with('error', __('messages.social_fund_request_already_processed'));
        }

        $totalCollected = Contribution::where('group_id', $disbursement->group_id)
            ->where('type', 'social_fund')
            ->where('status', 'confirmed')
            ->sum('amount');

        $totalDisbursed = SocialFundDisbursement::where('group_id', $disbursement->group_id)
            ->whereIn('status', ['approved', 'disbursed'])
            ->sum('amount');

        if ($disbursement->amount > ($totalCollected - $totalDisbursed)) {
            return back()->with('error', __('messages.social_fund_insufficient_balance'));
        }

        $disbursement->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $this->notificationService->notifyUser(
            $disbursement->user_id,
            __('messages.notif_social_fund_approved'),
            __('messages.notif_social_fund_approved_msg', ['amount' => $disbursement->amount]),
            'success'
        );

        $this->notificationService->notifyGroupRole(
            $disbursement->group_id,
            'treasurer',
            __('messages.notif_social_fund_approved'),
            __('messages.notif_social_fund_approved_msg', ['amount' => $disbursement->amount]),
            'info'
        );

        $this->notificationService->notifyGroup(
            $disbursement->group_id,
            __('messages.notif_social_fund_approved_group'),
            __('messages.notif_social_fund_approved_group_msg', ['name' => $disbursement->user->name, 'amount' => number_format($disbursement->amount)]),
            'success',
            'SocialFundDisbursement',
            $disbursement->id,
            'social_fund',
            $disbursement->user_id
        );

        $this->auditService->log('APPROVE', 'SocialFundDisbursement', $disbursement->id, 'Social fund disbursement approved');

        return redirect()->route('social-fund.disbursements.index')
            ->with('success', __('messages.social_fund_request_approved'));
    }

    public function disburse(SocialFundDisbursement $disbursement)
    {
        if ($disbursement->status !== 'approved') {
            return back()->with('error', __('messages.social_fund_request_must_be_approved'));
        }

        $disbursement->update([
            'status' => 'disbursed',
            'disbursed_by' => Auth::id(),
            'disbursed_at' => now(),
        ]);

        $this->notificationService->notifyUser(
            $disbursement->user_id,
            __('messages.notif_social_fund_disbursed'),
            __('messages.notif_social_fund_disbursed_msg', ['amount' => $disbursement->amount, 'name' => $disbursement->purpose]),
            'success',
            'SocialFundDisbursement',
            $disbursement->id,
            'social_fund'
        );

        $this->notificationService->notifyGroup(
            $disbursement->group_id,
            __('messages.notif_social_fund_disbursed_group'),
            __('messages.notif_social_fund_disbursed_group_msg', ['amount' => $disbursement->amount, 'name' => $disbursement->purpose]),
            'info',
            'SocialFundDisbursement',
            $disbursement->id,
            'social_fund',
            $disbursement->user_id
        );

        $this->auditService->log('DISBURSE', 'SocialFundDisbursement', $disbursement->id, 'Social fund disbursed');

        return redirect()->route('social-fund.disbursements.index')
            ->with('success', __('messages.social_fund_disbursed'));
    }

    public function reject(Request $request, SocialFundDisbursement $disbursement)
    {
        if ($disbursement->status !== 'pending') {
            return back()->with('error', __('messages.social_fund_request_already_processed'));
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $disbursement->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $this->notificationService->notifyUser(
            $disbursement->user_id,
            __('messages.notif_social_fund_rejected'),
            __('messages.notif_social_fund_rejected_msg', ['reason' => $validated['rejection_reason']]),
            'error'
        );

        $this->notificationService->notifyGroup(
            $disbursement->group_id,
            __('messages.notif_social_fund_rejected_group'),
            __('messages.notif_social_fund_rejected_group_msg', ['name' => $disbursement->user->name]),
            'warning',
            'SocialFundDisbursement',
            $disbursement->id,
            'social_fund',
            $disbursement->user_id
        );

        $this->auditService->log('REJECT', 'SocialFundDisbursement', $disbursement->id, 'Social fund disbursement rejected');

        return redirect()->route('social-fund.disbursements.index')
            ->with('success', __('messages.social_fund_request_rejected'));
    }
}
