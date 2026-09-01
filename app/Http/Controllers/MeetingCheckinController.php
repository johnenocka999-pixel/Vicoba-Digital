<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\GroupMember;
use App\Models\MeetingCheckinToken;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingCheckinController extends Controller
{
    protected AuditService $auditService;
    protected NotificationService $notificationService;

    public function __construct(AuditService $auditService, NotificationService $notificationService)
    {
        $this->auditService = $auditService;
        $this->notificationService = $notificationService;
    }

    public function show(string $token)
    {
        $checkinToken = MeetingCheckinToken::with('meeting')->where('token', $token)->first();

        if (! $checkinToken || ! $checkinToken->isValid()) {
            return view('meetings.checkin-expired');
        }

        $meeting = $checkinToken->meeting;

        if (Auth::check()) {
            $isMember = GroupMember::where('group_id', $meeting->group_id)
                ->where('user_id', Auth::id())
                ->where('status', 'active')
                ->exists();

            if (! $isMember) {
                return view('meetings.checkin-expired', ['reason' => 'not_member']);
            }

            Attendance::updateOrCreate(
                ['meeting_id' => $meeting->id, 'user_id' => Auth::id()],
                ['status' => 'present', 'checked_in_at' => now()]
            );

            $checkinToken->update(['used' => true]);
            $this->auditService->log('UPDATE', 'Meeting', $meeting->id, 'QR check-in: ' . Auth::user()->name);

            GroupMember::where('group_id', $meeting->group_id)
                ->where('status', 'active')
                ->whereIn('user_id', function ($q) use ($meeting) {
                    $q->select('user_id')->from('model_has_roles')
                        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                        ->whereIn('roles.name', ['chairperson', 'secretary']);
                })
                ->where('user_id', '!=', Auth::id())
                ->each(function ($member) use ($meeting) {
                    $this->notificationService->notifyUser(
                        $member->user_id,
                        __('messages.notif_member_checkin'),
                        __('messages.notif_member_checkin_msg', ['name' => Auth::user()->name, 'title' => $meeting->title]),
                        'info',
                        'Meeting',
                        $meeting->id
                    );
                });

            return view('meetings.checkin-success', compact('meeting'));
        }

        return redirect()->route('login')->with('checkin_token', $token);
    }
}
