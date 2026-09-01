<?php

namespace App\Console\Commands;

use App\Models\GroupMember;
use App\Models\Meeting;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendMeetingReminders extends Command
{
    protected $signature = 'vicoba:remind-meetings';

    protected $description = 'Send reminders for upcoming meetings';

    public function handle(NotificationService $notificationService)
    {
        $meetings = Meeting::where('meeting_date', '>=', now())
            ->where('meeting_date', '<=', now()->addDay())
            ->where('status', 'scheduled')
            ->get();

        $count = 0;
        foreach ($meetings as $meeting) {
            $members = GroupMember::where('group_id', $meeting->group_id)
                ->where('status', 'active')
                ->where('user_id', '!=', $meeting->created_by)
                ->get();
            foreach ($members as $member) {
                $notificationService->notifyUser(
                    $member->user_id,
                    __('messages.notif_meeting_reminder'),
                    __('messages.notif_meeting_reminder_msg', ['title' => $meeting->title, 'time' => $meeting->meeting_date->format('H:i'), 'date' => $meeting->meeting_date->format('d M')]),
                    'info',
                    'Meeting',
                    $meeting->id
                );
                $count++;
            }
            $this->info("Reminders sent for: {$meeting->title}");
        }
        $this->info("Total reminders sent: {$count}");

        return Command::SUCCESS;
    }
}
