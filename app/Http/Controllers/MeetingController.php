<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\GroupMember;
use App\Models\Meeting;
use App\Models\MeetingActionTask;
use App\Models\MeetingAgendaItem;
use App\Models\MeetingCheckinToken;
use App\Services\AuditService;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MeetingController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {
        $this->middleware('role:secretary,chairperson', ['except' => ['index', 'show', 'checkIn']]);
    }

    public function index()
    {
        $groupId = defaultGroupId();
        $meetings = $groupId ? Meeting::where('group_id', $groupId)->with('createdBy')->latest()->paginate(15) : collect();

        $stats = (object) [
            'upcoming_meetings' => $groupId ? Meeting::where('group_id', $groupId)->where('status', 'scheduled')->count() : 0,
            'held_this_month' => $groupId ? Meeting::where('group_id', $groupId)->where('status', 'completed')->whereMonth('meeting_date', now()->month)->count() : 0,
            'avg_attendance_rate' => '—',
            'missed_attendance' => 0,
        ];

        if ($groupId) {
            $completedMeetings = Meeting::where('group_id', $groupId)->where('status', 'completed')->pluck('id');
            $totalMembers = GroupMember::where('group_id', $groupId)->where('status', 'active')->count();
            if ($completedMeetings->isNotEmpty() && $totalMembers > 0) {
                $totalPresent = Attendance::whereIn('meeting_id', $completedMeetings)->present()->count();
                $totalPossible = $completedMeetings->count() * $totalMembers;
                $stats->avg_attendance_rate = $totalPossible > 0 ? round(($totalPresent / $totalPossible) * 100).'%' : '—';
                $totalMissed = Attendance::whereIn('meeting_id', $completedMeetings)->where('status', 'absent')->count();
                $stats->missed_attendance = $totalMissed;
            }
        }

        return view('meetings.index', compact('meetings', 'stats'));
    }

    public function create()
    {
        return view('meetings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meeting_date' => 'required|date|after:'.now()->subMinutes(30)->toDateTimeString(),
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'agenda.*.title' => 'nullable|string|max:255',
            'agenda.*.duration_minutes' => 'nullable|integer|min:1|max:180',
        ]);
        $groupId = defaultGroupId();
        $meeting = Meeting::create([
            'group_id' => $groupId,
            'title' => $validated['title'],
            'meeting_date' => $validated['meeting_date'],
            'location' => $validated['location'],
            'created_by' => Auth::id(),
            'notes' => $validated['notes'] ?? null,
            'status' => 'scheduled',
        ]);
        if (! empty($validated['agenda'])) {
            foreach (array_values($validated['agenda']) as $i => $item) {
                if (! empty($item['title'])) {
                    $meeting->agendaItems()->create([
                        'title' => $item['title'],
                        'duration_minutes' => $item['duration_minutes'] ?? null,
                        'order' => $i + 1,
                    ]);
                }
            }
        }
        $this->auditService->log('CREATE', 'Meeting', $meeting->id, "Meeting {$meeting->title} scheduled");
        $members = GroupMember::where('group_id', $groupId)->where('status', 'active')->where('user_id', '!=', Auth::id())->get();
        foreach ($members as $member) {
            $this->notificationService->notifyUser($member->user_id, __('messages.notif_meeting_scheduled'), __('messages.notif_meeting_scheduled_msg', ['title' => $meeting->title, 'date' => $meeting->meeting_date]), 'info', 'Meeting', $meeting->id);
        }

        return redirect()->route('meetings.index')->with('success', __('messages.meeting_created'));
    }

    public function edit(Meeting $meeting)
    {
        $meeting->load('agendaItems', 'actionTasks.assignedTo');

        return view('meetings.create', compact('meeting'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:scheduled,completed,cancelled',
        ]);
        $oldStatus = $meeting->status;
        $oldValues = $meeting->toArray();
        $meeting->update($validated);
        $this->auditService->log('UPDATE', 'Meeting', $meeting->id, "Meeting {$meeting->title} updated");

        $members = GroupMember::where('group_id', $meeting->group_id)
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->get();

        if (isset($validated['status']) && $validated['status'] !== $oldStatus) {
            $statusMessages = [
                'cancelled' => __('messages.notif_meeting_cancelled'),
                'completed' => __('messages.notif_meeting_completed'),
                'scheduled' => __('messages.notif_meeting_rescheduled'),
            ];
            $statusDescriptions = [
                'cancelled' => __('messages.notif_meeting_cancelled_msg', ['title' => $meeting->title]),
                'completed' => __('messages.notif_meeting_completed_msg', ['title' => $meeting->title]),
                'scheduled' => __('messages.notif_meeting_rescheduled_msg', ['title' => $meeting->title, 'date' => $meeting->meeting_date]),
            ];
            $statusTypes = [
                'cancelled' => 'warning',
                'completed' => 'success',
                'scheduled' => 'info',
            ];
            $newStatus = $validated['status'];
            foreach ($members as $member) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    $statusMessages[$newStatus] ?? __('messages.notif_meeting_updated'),
                    $statusDescriptions[$newStatus] ?? __('messages.notif_meeting_updated_msg', ['title' => $meeting->title, 'changes' => '']),
                    $statusTypes[$newStatus] ?? 'info',
                    'Meeting',
                    $meeting->id,
                );
            }
        } else {
            $detailChanges = [];
            if (isset($validated['meeting_date']) && $validated['meeting_date'] !== $oldValues['meeting_date'] ?? null) {
                $detailChanges[] = "date/time: {$validated['meeting_date']}";
            }
            if (isset($validated['location']) && ($validated['location'] ?? '') !== ($oldValues['location'] ?? '')) {
                $detailChanges[] = "location: {$validated['location']}";
            }
            if (isset($validated['title']) && $validated['title'] !== ($oldValues['title'] ?? '')) {
                $detailChanges[] = "title: {$validated['title']}";
            }
            if (! empty($detailChanges)) {
                foreach ($members as $member) {
                    $this->notificationService->notifyUser(
                        $member->user_id,
                        __('messages.notif_meeting_updated'),
                        __('messages.notif_meeting_updated_msg', ['title' => $meeting->title, 'changes' => implode(', ', $detailChanges)]),
                        'info',
                        'Meeting',
                        $meeting->id,
                    );
                }
            }
        }

        return redirect()->route('meetings.index')->with('success', __('messages.meeting_updated'));
    }

    public function destroy(Meeting $meeting)
    {
        $meetingTitle = $meeting->title;
        $members = GroupMember::where('group_id', $meeting->group_id)
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->get();

        $this->auditService->log('DELETE', 'Meeting', $meeting->id, "Meeting {$meeting->title} deleted", $meeting->toArray(), []);
        $meeting->delete();

        foreach ($members as $member) {
            $this->notificationService->notifyUser(
                $member->user_id,
                __('messages.notif_meeting_deleted'),
                __('messages.notif_meeting_deleted_msg', ['title' => $meetingTitle]),
                'warning',
                'Meeting',
                $meeting->id,
            );
        }

        return redirect()->route('meetings.index')->with('success', __('messages.meeting_deleted'));
    }

    public function show(Meeting $meeting)
    {
        $meeting->load('createdBy', 'attendances.user', 'agendaItems', 'actionTasks.assignedTo');
        $members = GroupMember::where('group_id', $meeting->group_id)->where('status', 'active')->with('user')->get();
        $myAttendance = Attendance::where('meeting_id', $meeting->id)->where('user_id', Auth::id())->first();

        $checkInUrl = route('meetings.check-in', $meeting);
        $qrCodeSvg = null;
        $checkinToken = null;

        // Get or create a valid token for this meeting
        $checkinToken = MeetingCheckinToken::where('meeting_id', $meeting->id)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (! $checkinToken) {
            $checkinToken = MeetingCheckinToken::generateFor($meeting);
        }

        $qrUrl = route('meetings.qr-checkin', $checkinToken->token);

        try {
            $qrCodeSvg = QrCode::size(200)->generate($qrUrl);
        } catch (\Exception $e) {
            $qrCodeSvg = null;
        }

        return view('meetings.show', compact('meeting', 'members', 'myAttendance', 'qrCodeSvg', 'checkInUrl', 'checkinToken'));
    }

    public function checkIn(Meeting $meeting)
    {
        if ($meeting->status === 'cancelled') {
            return back()->with('error', __('messages.meeting_cancelled'));
        }
        $isMember = GroupMember::where('group_id', $meeting->group_id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->exists();
        if (! $isMember) {
            return back()->with('error', __('messages.not_active_member'));
        }
        Attendance::updateOrCreate(
            ['meeting_id' => $meeting->id, 'user_id' => Auth::id()],
            ['status' => 'present', 'checked_in_at' => now()]
        );
        $this->auditService->log('UPDATE', 'Meeting', $meeting->id, 'Member checked in: '.Auth::user()->name);

        return back()->with('success', __('messages.check_in_success'));
    }

    public function markAttendance(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'attendances' => 'required|array',
            'attendances.*.user_id' => 'required|exists:users,id',
            'attendances.*.status' => 'required|in:present,absent,excused',
        ]);
        $memberIds = GroupMember::where('group_id', $meeting->group_id)->where('status', 'active')->pluck('user_id')->toArray();
        foreach ($validated['attendances'] as $att) {
            if (! in_array($att['user_id'], $memberIds)) {
                return back()->with('error', __('messages.error_not_active_member', ['id' => $att['user_id']]));
            }
            Attendance::updateOrCreate(
                ['meeting_id' => $meeting->id, 'user_id' => $att['user_id']],
                ['status' => $att['status']]
            );
            if ($att['status'] === 'absent') {
                $this->notificationService->notifyUser(
                    $att['user_id'],
                    __('messages.notif_attendance_absent'),
                    __('messages.notif_attendance_absent_msg', ['title' => $meeting->title]),
                    'warning',
                    'Meeting',
                    $meeting->id
                );
            }
        }
        $this->auditService->log('UPDATE', 'Meeting', $meeting->id, "Attendance recorded for {$meeting->title}");

        return back()->with('success', __('messages.attendance_recorded'));
    }

    public function saveMinutes(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'minutes' => 'nullable|string',
            'status' => 'nullable|in:completed',
        ]);
        $meeting->update([
            'minutes' => $validated['minutes'],
            'status' => $validated['status'] ?? $meeting->status,
        ]);
        $this->auditService->log('UPDATE', 'Meeting', $meeting->id, $validated['status'] === 'completed' ? "Meeting {$meeting->title} completed" : "Minutes saved for {$meeting->title}");

        if (! empty($validated['minutes'])) {
            $members = GroupMember::where('group_id', $meeting->group_id)
                ->where('status', 'active')
                ->where('user_id', '!=', Auth::id())
                ->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    __('messages.notif_meeting_minutes'),
                    __('messages.notif_meeting_minutes_msg', ['title' => $meeting->title]),
                    'info',
                    'Meeting',
                    $meeting->id
                );
            }
        }

        return back()->with('success', $validated['status'] === 'completed' ? __('messages.meeting_completed') : __('messages.minutes_saved'));
    }

    public function exportPdf(Meeting $meeting)
    {
        $meeting->load('createdBy', 'attendances.user', 'agendaItems');
        $members = GroupMember::where('group_id', $meeting->group_id)->where('status', 'active')->with('user')->get();
        $pdf = Pdf::loadView('meetings.pdf', compact('meeting', 'members'));

        return $pdf->download("meeting-{$meeting->id}-minutes.pdf");
    }

    public function addAgendaItem(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:180',
        ]);
        $maxOrder = $meeting->agendaItems()->max('order') ?? 0;
        $meeting->agendaItems()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'order' => $maxOrder + 1,
        ]);

        $members = GroupMember::where('group_id', $meeting->group_id)
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->get();

        foreach ($members as $member) {
            $this->notificationService->notifyUser(
                $member->user_id,
                __('messages.notif_meeting_agenda_updated'),
                __('messages.notif_meeting_agenda_updated_msg', ['title' => $meeting->title, 'item' => $validated['title']]),
                'info',
                'Meeting',
                $meeting->id,
            );
        }

        return back()->with('success', __('messages.agenda_item_added'));
    }

    public function updateAgendaItem(Request $request, MeetingAgendaItem $agendaItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:180',
            'status' => 'required|in:pending,discussed,skipped',
        ]);
        $oldTitle = $agendaItem->title;
        $agendaItem->update($validated);

        $meeting = $agendaItem->meeting;
        if ($meeting) {
            $members = GroupMember::where('group_id', $meeting->group_id)
                ->where('status', 'active')
                ->where('user_id', '!=', Auth::id())
                ->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    __('messages.notif_agenda_item_updated'),
                    __('messages.notif_agenda_item_updated_msg', ['title' => $meeting->title, 'item' => $agendaItem->title]),
                    'info',
                    'Meeting',
                    $meeting->id,
                );
            }
        }

        return back()->with('success', __('messages.agenda_item_updated'));
    }

    public function removeAgendaItem(MeetingAgendaItem $agendaItem)
    {
        $agendaTitle = $agendaItem->title;
        $meeting = $agendaItem->meeting;
        $agendaItem->delete();

        if ($meeting) {
            $members = GroupMember::where('group_id', $meeting->group_id)
                ->where('status', 'active')
                ->where('user_id', '!=', Auth::id())
                ->get();
            foreach ($members as $member) {
                $this->notificationService->notifyUser(
                    $member->user_id,
                    __('messages.notif_agenda_item_removed'),
                    __('messages.notif_agenda_item_removed_msg', ['title' => $meeting->title, 'item' => $agendaTitle]),
                    'warning',
                    'Meeting',
                    $meeting->id,
                );
            }
        }

        return back()->with('success', __('messages.agenda_item_removed'));
    }

    public function addActionTask(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after:today',
        ]);
        $meeting->actionTasks()->create($validated);
        $this->notificationService->notifyUser($validated['assigned_to'], __('messages.notif_action_task_assigned'), __('messages.notif_action_task_assigned_msg', ['task' => $validated['title'], 'title' => $meeting->title]), 'info', 'Meeting', $meeting->id);

        return back()->with('success', __('messages.action_task_created'));
    }

    public function updateActionTask(Request $request, MeetingActionTask $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);
        $oldStatus = $task->status;
        $task->update($validated);

        if ($validated['status'] !== $oldStatus && $task->assigned_to !== Auth::id()) {
            $statusMessages = [
                'completed' => 'success',
                'cancelled' => 'warning',
                'in_progress' => 'info',
                'pending' => 'info',
            ];
            $statusLabels = [
                'completed' => 'completed',
                'cancelled' => 'cancelled',
                'in_progress' => 'moved to in progress',
                'pending' => 'moved back to pending',
            ];
            $this->notificationService->notifyUser(
                $task->assigned_to,
                __('messages.notif_task_status_updated'),
                __('messages.notif_task_status_updated_msg', ['task' => $task->title, 'status' => $statusLabels[$validated['status']]]),
                $statusMessages[$validated['status']] ?? 'info',
                'Meeting',
                $task->meeting_id,
            );
        }

        return back()->with('success', __('messages.task_updated'));
    }

    public function removeActionTask(MeetingActionTask $task)
    {
        $taskTitle = $task->title;
        $assignedTo = $task->assigned_to;
        $meetingId = $task->meeting_id;
        $task->delete();

        if ($assignedTo && $assignedTo !== Auth::id()) {
            $this->notificationService->notifyUser(
                $assignedTo,
                __('messages.notif_task_removed'),
                __('messages.notif_task_removed_msg', ['task' => $taskTitle]),
                'warning',
                'Meeting',
                $meetingId,
            );
        }

        return back()->with('success', __('messages.task_removed'));
    }
}
