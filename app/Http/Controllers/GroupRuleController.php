<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class GroupRuleController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $group = defaultGroup();

        return view('admin.groups.rules', compact('group'));
    }

    public function edit()
    {
        $group = defaultGroup();

        return view('admin.groups.rules-edit', compact('group'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'rules' => 'nullable|string|max:10000',
        ]);

        $group = defaultGroup();
        $group->update(['rules' => $validated['rules'] ?? null]);

        $this->auditService->log('UPDATE', 'Group', $group->id, 'Group rules updated');

        $members = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->get();

        foreach ($members as $member) {
            $this->notificationService->notifyUser(
                $member->user_id,
                __('messages.notif_group_rules_updated'),
                __('messages.notif_group_rules_updated_msg'),
                'info',
                'Group',
                $group->id,
            );
        }

        return redirect()->route('admin.groups.rules')
            ->with('success', __('messages.rules_updated'));
    }
}
