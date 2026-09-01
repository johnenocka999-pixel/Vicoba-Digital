<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService,
    ) {}

    public function index()
    {
        return redirect()->route('admin.groups.show', defaultGroup());
    }

    public function create()
    {
        return redirect()->route('admin.groups.edit', defaultGroup());
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.groups.edit', defaultGroup());
    }

    public function show(Group $group)
    {
        $group->load(['groupMembers.user', 'groupMembers.role']);

        return view('admin.groups.show', compact('group'));
    }

    public function edit(Group $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contribution_minimum' => 'required|numeric|min:0',
            'social_fund_amount' => 'required|numeric|min:0',
            'registration_fee' => 'required|numeric|min:0',
            'max_members' => 'required|integer|min:15|max:50',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'start_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);
        $oldValues = $group->toArray();
        $group->update($validated);
        $this->auditService->log('UPDATE', 'Group', $group->id, "Group {$group->name} updated", $oldValues, $group->fresh()->toArray());

        $financialChanged = ($oldValues['contribution_minimum'] ?? null) != $validated['contribution_minimum']
            || ($oldValues['interest_rate'] ?? null) != $validated['interest_rate']
            || ($oldValues['social_fund_amount'] ?? null) != $validated['social_fund_amount']
            || ($oldValues['registration_fee'] ?? null) != $validated['registration_fee'];
        $statusChanged = ($oldValues['status'] ?? null) !== $validated['status'];

        if ($financialChanged) {
            $changes = [];
            if (($oldValues['contribution_minimum'] ?? null) != $validated['contribution_minimum']) {
                $changes[] = "contribution minimum: {$validated['contribution_minimum']} TSh";
            }
            if (($oldValues['interest_rate'] ?? null) != $validated['interest_rate']) {
                $changes[] = "interest rate: {$validated['interest_rate']}%";
            }
            if (($oldValues['social_fund_amount'] ?? null) != $validated['social_fund_amount']) {
                $changes[] = "social fund: {$validated['social_fund_amount']} TSh";
            }
            if (($oldValues['registration_fee'] ?? null) != $validated['registration_fee']) {
                $changes[] = "registration fee: {$validated['registration_fee']} TSh";
            }
            $this->notificationService->notifyGroup(
                $group->id,
                __('messages.notif_group_settings_updated'),
                __('messages.notif_group_settings_updated_msg', ['changes' => implode(', ', $changes)]),
                'warning',
                'Group',
                $group->id,
                'system'
            );
        }

        if ($statusChanged && $validated['status'] === 'inactive') {
            $this->notificationService->notifyGroup(
                $group->id,
                __('messages.notif_group_deactivated'),
                __('messages.notif_group_deactivated_msg'),
                'warning',
                'Group',
                $group->id,
                'system'
            );
        }

        return redirect()->route('admin.groups.show', $group)->with('success', __('messages.group_updated'));
    }

    public function addMember(Request $request, Group $group)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $group->loadCount('groupMembers');
        if ($group->group_members_count >= $group->max_members) {
            return back()->with('error', __('messages.error_max_members_reached', ['max' => $group->max_members]));
        }

        if ($group->users()->where('user_id', $validated['user_id'])->exists()) {
            return back()->with('error', __('messages.error_already_member'));
        }
        $group->users()->attach($validated['user_id'], [
            'role_id' => $validated['role_id'],
            'status' => 'active',
            'joined_at' => now(),
        ]);
        $this->auditService->log('CREATE', 'GroupMember', $group->id, "Member added to {$group->name}", [], $validated);

        $newMember = User::find($validated['user_id']);
        $members = GroupMember::where('group_id', $group->id)->where('status', 'active')->get();
        foreach ($members as $m) {
            if ($m->user_id !== auth()->id()) {
                $this->notificationService->notifyUser($m->user_id, __('messages.notif_member_added'), __('messages.notif_member_added_msg', ['name' => $newMember->name]), 'info', 'User', $validated['user_id']);
            }
        }

        return back()->with('success', __('messages.member_added_to_group'));
    }

    public function removeMember(Group $group, User $user)
    {
        $group->users()->detach($user->id);
        $this->auditService->log('DELETE', 'GroupMember', $group->id, "Member removed from {$group->name}");

        $members = GroupMember::where('group_id', $group->id)->where('status', 'active')->get();
        foreach ($members as $m) {
            if ($m->user_id !== auth()->id()) {
                $this->notificationService->notifyUser($m->user_id, __('messages.notif_member_removed'), __('messages.notif_member_removed_msg', ['name' => $user->name]), 'warning', 'User', $user->id);
            }
        }

        return back()->with('success', __('messages.member_removed_from_group'));
    }

    public function destroy(Group $group)
    {
        return back()->with('error', __('messages.error_cannot_delete_group'));
    }
}
