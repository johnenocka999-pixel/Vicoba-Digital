<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserNotificationPreference;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $query = User::with('roles');
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($role = $request->role) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $role));
        }
        $users = $query->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);
        $user->roles()->attach($validated['role_id']);
        $user->groups()->attach(defaultGroupId(), [
            'status' => 'active',
            'joined_at' => now(),
            'activated_at' => now(),
        ]);
        $this->auditService->log('CREATE', 'User', $user->id, "User {$user->name} created by admin", [], $user->toArray());

        UserNotificationPreference::firstOrCreate(
            ['user_id' => $user->id, 'notification_type' => '*'],
            ['email' => true, 'in_app' => true]
        );

        $this->notificationService->notifyUser($user->id, __('messages.notif_welcome'), __('messages.notif_welcome_msg', ['group' => defaultGroup()?->name ?? 'the group']), 'success');

        $members = \App\Models\GroupMember::where('group_id', defaultGroupId())->where('status', 'active')->get();
        foreach ($members as $m) {
            if ($m->user_id !== auth()->id() && $m->user_id !== $user->id) {
                $this->notificationService->notifyUser($m->user_id, __('messages.notif_member_added'), __('messages.notif_member_added_msg', ['name' => $user->name]), 'info', 'User', $user->id);
            }
        }

        $redirectRoute = auth()->user()->hasRole('secretary') ? 'members.index' : 'admin.users.index';
        return redirect()->route($redirectRoute)->with('success', __('messages.user_created'));
    }

    public function show(User $user)
    {
        $user->load('roles', 'groups');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|min:10|max:15|regex:/^(\+?\d{1,3}[-.\s]?)?\d{9,12}$/',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean',
        ]);
        $oldValues = $user->toArray();
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'is_active' => $validated['is_active'] ?? true,
        ]);
        $user->roles()->sync([$validated['role_id']]);
        if ($user->groups()->count() === 0) {
            $user->groups()->attach(defaultGroupId(), ['status' => 'active', 'joined_at' => now(), 'activated_at' => now()]);
        }
        $this->auditService->log('UPDATE', 'User', $user->id, "User {$user->name} updated", $oldValues, $user->fresh()->toArray());

        $this->notificationService->notifyUser(
            $user->id,
            __('messages.notif_profile_updated'),
            __('messages.notif_profile_updated_msg'),
            'info',
            'User',
            $user->id
        );

        if (isset($validated['is_active']) && ! $validated['is_active']) {
            $this->notificationService->notifyUser(
                $user->id,
                __('messages.notif_account_deactivated'),
                __('messages.notif_account_deactivated_msg'),
                'warning',
                'User',
                $user->id
            );
        }

        return redirect()->route('admin.users.index')->with('success', __('messages.user_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', __('messages.error_cannot_delete_self'));
        }
        $deletedName = $user->name;
        $groupId = $user->groups()->first()?->group_id;
        $this->auditService->log('DELETE', 'User', $user->id, "User {$user->name} deleted", $user->toArray(), []);
        $user->delete();

        if ($groupId) {
            $members = \App\Models\GroupMember::where('group_id', $groupId)
                ->where('status', 'active')
                ->where('user_id', '!=', auth()->id())
                ->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    __('messages.notif_member_removed'),
                    __('messages.notif_member_removed_msg', ['name' => $deletedName]),
                    'warning',
                    'User',
                    null
                );
            }
        }

        return redirect()->route('admin.users.index')->with('success', __('messages.user_deleted'));
    }

    public function exportCsv()
    {
        $users = User::with('roles')->get();
        $csv = "Name,Email,Phone,Roles,Status\n";
        foreach ($users as $u) {
            $roles = $u->roles->pluck('name')->implode('; ');
            $csv .= "\"{$this->sanitizeCsv($u->name)}\",\"{$this->sanitizeCsv($u->email)}\",\"{$this->sanitizeCsv($u->phone)}\",\"{$this->sanitizeCsv($roles)}\",".($u->is_active ? 'Active' : 'Inactive')."\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="users.csv"');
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
