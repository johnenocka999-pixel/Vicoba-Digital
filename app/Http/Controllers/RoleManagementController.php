<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class RoleManagementController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $roles = Role::withCount('users')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles',
            'description' => 'nullable|string|max:255',
        ]);
        Role::create($validated);
        $this->auditService->log('CREATE', 'Role', 0, "Role {$validated['name']} created");

        $this->notifyAdmins('notif_role_created', __('messages.notif_role_created'), __('messages.notif_role_created_msg', ['name' => $validated['name']]));

        return redirect()->route('admin.roles.index')->with('success', __('messages.role_created'));
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,'.$role->id,
            'description' => 'nullable|string|max:255',
        ]);
        $oldName = $role->name;
        $role->update($validated);
        $this->auditService->log('UPDATE', 'Role', $role->id, "Role {$role->name} updated");

        $users = $role->users()->get();
        foreach ($users as $user) {
            $this->notificationService->notifyUser(
                $user->id,
                __('messages.notif_role_updated'),
                __('messages.notif_role_updated_msg', ['old' => $oldName, 'new' => $role->name]),
                'info',
                'Role',
                $role->id,
            );
        }

        return redirect()->route('admin.roles.index')->with('success', __('messages.role_updated'));
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', __('messages.error_cannot_delete_role_with_users'));
        }
        $roleName = $role->name;
        $role->delete();
        $this->auditService->log('DELETE', 'Role', $role->id, "Role {$roleName} deleted");

        $this->notifyAdmins('notif_role_deleted', __('messages.notif_role_deleted'), __('messages.notif_role_deleted_msg', ['name' => $roleName]));

        return redirect()->route('admin.roles.index')->with('success', __('messages.role_deleted'));
    }

    protected function notifyAdmins(string $key, string $title, string $message): void
    {
        $groupId = defaultGroupId();
        if (! $groupId) {
            return;
        }
        \App\Models\GroupMember::where('group_id', $groupId)
            ->where('status', 'active')
            ->where('user_id', '!=', auth()->id())
            ->each(function ($member) use ($title, $message) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    $title,
                    $message,
                    'info'
                );
            });
    }
}
