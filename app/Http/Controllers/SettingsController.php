<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $groups = Setting::select('group')->distinct()->pluck('group')->toArray();
        $settings = [];
        foreach ($groups as $group) {
            $settings[$group] = Setting::where('group', $group)->get();
        }

        return view('admin.settings.index', compact('settings', 'groups'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string|max:1000',
        ]);
        $allowedKeys = Setting::pluck('key')->toArray();
        foreach ($validated['settings'] as $key => $value) {
            if (in_array($key, $allowedKeys)) {
                Setting::set($key, $value);
            }
        }
        $this->auditService->log('UPDATE', 'Settings', 0, 'System settings updated');

        $this->notificationService->notifyGroupRole(
            defaultGroupId(),
            'chairperson',
            __('messages.notif_settings_updated'),
            __('messages.notif_settings_updated_msg', ['name' => auth()->user()->name]),
            'info'
        );

        $this->notificationService->notifyGroup(
            defaultGroupId(),
            __('messages.notif_settings_updated_group'),
            __('messages.notif_settings_updated_group_msg', ['name' => auth()->user()->name]),
            'info',
            null,
            null,
            null,
            auth()->id()
        );

        return back()->with('success', __('messages.settings_saved'));
    }
}
