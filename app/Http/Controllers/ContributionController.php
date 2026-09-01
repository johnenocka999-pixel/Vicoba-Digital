<?php

namespace App\Http\Controllers;

use App\Exports\ContributionsExport;
use App\Http\Requests\StoreContributionRequest;
use App\Models\Contribution;
use App\Models\GroupMember;
use App\Services\AuditService;
use App\Services\ContributionService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ContributionController extends Controller
{
    public function __construct(
        protected ContributionService $contributionService,
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Contribution::with('user', 'group')->where('group_id', defaultGroupId());
        if (! $user->hasRole('treasurer') || $request->mine) {
            $query->where('user_id', $user->id);
        }
        if ($search = $request->search) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }
        if ($type = $request->type) {
            $query->where('type', $type);
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        if ($request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        $contributions = $query->latest()->paginate(15);

        $groupId = defaultGroupId();
        $userFilter = (! $user->hasRole('treasurer') || $request->mine) ? $user->id : null;
        $totalMembers = $userFilter
            ? 1
            : GroupMember::where('group_id', $groupId)->count();
        $weeklyBase = Contribution::where('group_id', $groupId)
            ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
        $monthlyBase = Contribution::where('group_id', $groupId)
            ->whereMonth('transaction_date', now()->month);
        if ($userFilter) {
            $weeklyBase->where('user_id', $userFilter);
            $monthlyBase->where('user_id', $userFilter);
        }
        $summary = [
            'contributionsThisWeek' => (clone $weeklyBase)->sum('amount'),
            'contributionsThisMonth' => (clone $monthlyBase)->sum('amount'),
            'membersPaidThisWeek' => $userFilter ? ($weeklyBase->exists() ? 1 : 0) : (clone $weeklyBase)->distinct('user_id')->count('user_id'),
            'membersNotYetPaid' => $userFilter ? 0 : $totalMembers - (clone $weeklyBase)->distinct('user_id')->count('user_id'),
        ];

        return view('contributions.index', compact('contributions', 'summary'));
    }

    public function create(Request $request)
    {
        $group = defaultGroup();
        $groupMembers = $group ? $group->groupMembers->load('user')->pluck('user.name', 'user_id')->toArray() : [];
        $presetType = $request->query('type', 'weekly');

        return view('contributions.create', compact('group', 'groupMembers', 'presetType'));
    }

    public function store(StoreContributionRequest $request)
    {
        $validated = $request->validated();
        $userId = $validated['user_id'] ?? Auth::id();
        $this->contributionService->recordContribution(
            defaultGroupId(),
            $userId,
            $validated['amount'],
            $validated['type'],
            $validated['notes'] ?? null,
            $validated['transaction_date'] ?? null,
        );

        return redirect()->route('contributions.index')->with('success', __('messages.contribution_recorded'));
    }

    public function show(Contribution $contribution)
    {
        $this->authorizeContribution($contribution);
        $contribution->load('user', 'group');

        return view('contributions.show', compact('contribution'));
    }

    public function edit(Contribution $contribution)
    {
        $this->authorizeContribution($contribution);
        $group = defaultGroup();
        $groupMembers = $group ? $group->groupMembers->load('user')->pluck('user.name', 'user_id')->toArray() : [];

        return view('contributions.create', compact('contribution', 'group', 'groupMembers'));
    }

    public function update(Request $request, Contribution $contribution)
    {
        $this->authorizeContribution($contribution);
        $old = $contribution->toArray();
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:weekly,social_fund,penalty',
            'notes' => 'nullable|string|max:500',
        ]);
        $contribution->update($validated);
        $this->auditService->log('UPDATE', 'Contribution', $contribution->id, "Contribution #{$contribution->id} updated", $old, $contribution->fresh()->toArray());

        $this->notificationService->notifyUser(
            $contribution->user_id,
            __('messages.notif_contribution_updated'),
            __('messages.notif_contribution_updated_msg', ['amount' => number_format($validated['amount']), 'type' => __("messages.{$validated['type']}")]),
            'info',
            'Contribution',
            $contribution->id,
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_contribution_updated_group'),
            __('messages.notif_contribution_updated_group_msg', ['name' => $contribution->user->name ?? __('messages.unknown'), 'amount' => number_format($validated['amount'])]),
            'info',
            'Contribution',
            $contribution->id,
            null,
            $contribution->user_id
        );

        return redirect()->route('contributions.index')->with('success', __('messages.contribution_updated'));
    }

    public function destroy(Contribution $contribution)
    {
        $this->authorizeContribution($contribution);
        $userId = $contribution->user_id;
        $amount = $contribution->amount;
        $this->ledgerService->reverseEntry('Contribution', $contribution->id, 'Contribution #'.$contribution->id.' deleted — reversed');
        $this->auditService->log('DELETE', 'Contribution', $contribution->id, "Contribution #{$contribution->id} deleted", $contribution->toArray(), []);
        $contribution->delete();

        $this->notificationService->notifyUser(
            $userId,
            __('messages.notif_contribution_deleted'),
            __('messages.notif_contribution_deleted_msg', ['amount' => number_format($amount)]),
            'warning',
            'Contribution',
            $contribution->id,
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_contribution_deleted_group'),
            __('messages.notif_contribution_deleted_group_msg', ['name' => \App\Models\User::find($userId)->name ?? __('messages.unknown'), 'amount' => number_format($amount)]),
            'warning',
            'Contribution',
            $contribution->id,
            null,
            $userId
        );

        return redirect()->route('contributions.index')->with('success', __('messages.contribution_deleted'));
    }

    private function authorizeContribution(Contribution $contribution): void
    {
        $user = Auth::user();
        if ($user->hasRole('member') && $contribution->user_id !== $user->id) {
            abort(403);
        }
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $query = Contribution::with('user', 'group')
            ->where('group_id', defaultGroupId());
        if (! $user->hasRole('treasurer') || $request->mine) {
            $query->where('user_id', $user->id);
        }
        $contributions = $query->latest()->get();
        $csv = "Date,Member,Type,Amount,Status\n";
        foreach ($contributions as $c) {
            $csv .= "{$c->transaction_date},\"{$this->sanitizeCsv($c->user->name)}\",{$c->type},{$c->amount},{$c->status}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="contributions.csv"');
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $groupId = defaultGroupId();

        return Excel::download(new ContributionsExport($groupId, $user, $request->mine), 'contributions.xlsx');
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
