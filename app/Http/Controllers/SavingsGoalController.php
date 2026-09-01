<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\SavingsGoal;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingsGoalController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $query = SavingsGoal::with('group', 'user')
            ->where('group_id', defaultGroupId());

        $user = Auth::user();
        $isPersonal = $request->boolean('mine') || ! $user->hasRole('chairperson');
        if ($isPersonal) {
            $query->where('user_id', $user->id);
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $goals = $query->latest()->paginate(15);

        return view('savings-goals.index', compact('goals'));
    }

    public function create()
    {
        return view('savings-goals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1000',
            'deadline' => 'nullable|date|after:-1 day',
            'current_amount' => 'nullable|numeric|min:0',
        ]);

        $goal = SavingsGoal::create([
            'group_id' => defaultGroupId(),
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'target_amount' => $validated['target_amount'],
            'current_amount' => $validated['current_amount'] ?? 0,
            'deadline' => $validated['deadline'] ?? null,
        ]);
        $this->syncGoalFromContributions($goal);
        $this->auditService->log('CREATE', 'SavingsGoal', $goal->id, "Savings goal '{$goal->name}' created");

        return redirect()->route('savings-goals.index')->with('success', __('messages.savings_goal_created'));
    }

    public function edit(SavingsGoal $savingsGoal)
    {
        $this->authorizeAccess($savingsGoal);

        return view('savings-goals.edit', compact('savingsGoal'));
    }

    public function update(Request $request, SavingsGoal $savingsGoal)
    {
        $this->authorizeAccess($savingsGoal);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1000',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date|after:-1 day',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $old = $savingsGoal->toArray();
        $oldStatus = $savingsGoal->status;
        $savingsGoal->update($validated);
        $this->syncGoalFromContributions($savingsGoal);
        $this->auditService->log('UPDATE', 'SavingsGoal', $savingsGoal->id, "Savings goal '{$savingsGoal->name}' updated", $old, $savingsGoal->fresh()->toArray());

        $newStatus = $savingsGoal->status;
        if ($oldStatus !== 'completed' && $newStatus === 'cancelled') {
            $this->notificationService->notifyUser(
                $savingsGoal->user_id,
                __('messages.notif_savings_goal_cancelled'),
                __('messages.notif_savings_goal_cancelled_msg', ['name' => $savingsGoal->name]),
                'warning',
                'SavingsGoal',
                $savingsGoal->id,
            );
            $this->notificationService->notifyGroup(
                $savingsGoal->group_id,
                __('messages.notif_savings_goal_cancelled_group'),
                __('messages.notif_savings_goal_cancelled_group_msg', ['name' => $savingsGoal->user->name ?? __('messages.unknown'), 'name_goal' => $savingsGoal->name]),
                'warning',
                'SavingsGoal',
                $savingsGoal->id,
                null,
                $savingsGoal->user_id
            );
        }

        return redirect()->route('savings-goals.index')->with('success', __('messages.savings_goal_updated'));
    }

    public function destroy(SavingsGoal $savingsGoal)
    {
        $this->authorizeAccess($savingsGoal);
        $this->auditService->log('DELETE', 'SavingsGoal', $savingsGoal->id, "Savings goal '{$savingsGoal->name}' deleted", $savingsGoal->toArray(), []);
        $savingsGoal->delete();

        return redirect()->route('savings-goals.index')->with('success', __('messages.savings_goal_deleted'));
    }

    protected function syncGoalFromContributions(SavingsGoal $goal): void
    {
        $totalSaved = Contribution::where('group_id', $goal->group_id)
            ->where('user_id', $goal->user_id)
            ->where('status', 'confirmed')
            ->sum('amount');
        $goal->current_amount = max($goal->current_amount, $totalSaved);
        if ($goal->current_amount >= $goal->target_amount && $goal->status === 'active') {
            $goal->status = 'completed';
            $this->notificationService->notifyUser(
                $goal->user_id,
                __('messages.notif_savings_goal_completed'),
                __('messages.notif_savings_goal_completed_msg', ['name' => $goal->name, 'amount' => number_format($goal->target_amount)]),
                'success',
                'SavingsGoal',
                $goal->id,
            );
            $this->notificationService->notifyGroup(
                $goal->group_id,
                __('messages.notif_savings_goal_completed_group'),
                __('messages.notif_savings_goal_completed_group_msg', ['name' => $goal->user->name ?? __('messages.unknown'), 'name_goal' => $goal->name]),
                'success',
                'SavingsGoal',
                $goal->id,
                null,
                $goal->user_id
            );
        }
        $goal->save();
    }

    protected function authorizeAccess(SavingsGoal $goal): void
    {
        $user = Auth::user();
        if (! $user->hasRole('chairperson') && $goal->user_id !== $user->id) {
            abort(403);
        }
    }
}
