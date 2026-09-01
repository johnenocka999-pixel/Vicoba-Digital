<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Meeting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MeetingSeeder extends Seeder
{
    public function run(): void
    {
        Attendance::query()->delete();
        Meeting::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $memberIds = GroupMember::where('group_id', $group->id)->where('status', 'active')->pluck('user_id');
        $secretary = User::where('email', 'juma@gmail.com')->first();
        $creatorId = $secretary?->id ?? 1;

        $pastMeetings = [];
        $totalMeetings = 10;
        $meetingData = [
            ['week' => 9, 'title' => 'Inaugural VICOBA Meeting', 'attendanceRate' => 60, 'notes' => 'Group officially launched. Constitution adopted. Officers elected.', 'minutes' => 'Meeting opened at 14:00 by founding chairperson Rehema Said. Group constitution presented and unanimously adopted. Officer elections held. Meeting adjourned at 16:00.'],
            ['week' => 8, 'title' => 'Weekly VICOBA Meeting - Week 2', 'attendanceRate' => 68, 'notes' => 'First contribution cycle begins. Membership fees collected.', 'minutes' => 'Opening prayer. First weekly contributions collected from all members. Registration fee payments confirmed. Social fund established.'],
            ['week' => 7, 'title' => 'Weekly VICOBA Meeting - Week 3', 'attendanceRate' => 72, 'notes' => 'Regular weekly meeting. Minor late contributions noted.', 'minutes' => 'Contributions collected. Two members paid late - fines applied per constitution. Loan policy discussion initiated.'],
            ['week' => 5, 'title' => 'Weekly VICOBA Meeting - Week 5', 'attendanceRate' => 75, 'notes' => 'First loan applications discussed. Contribution review.', 'minutes' => 'All contributions received. First loan applications reviewed - committee to assess eligibility. Social fund disbursement request received from Neema.'],
            ['week' => 4, 'title' => 'Weekly VICOBA Meeting - Week 6', 'attendanceRate' => 78, 'notes' => 'Loan disbursements approved. Active savings discussion.', 'minutes' => 'Neema\'s loan application approved (100,000 TSh). Contribution rates improving. Members encouraged to maintain savings goals.'],
            ['week' => 3, 'title' => 'Weekly VICOBA Meeting - Week 7', 'attendanceRate' => 72, 'notes' => 'Loan repayment follow-up. New applications received.', 'minutes' => 'Neema partial repayment received. Baraka submitted loan application. Attendance slightly lower - excuses noted for 3 members.'],
            ['week' => 2, 'title' => 'Weekly VICOBA Meeting - Week 8', 'attendanceRate' => 80, 'notes' => 'Multiple loan applications. Financial literacy session.', 'minutes' => 'Baraka\'s loan approved (80,000 TSh). Brief financial literacy session on responsible borrowing. David and Grace submitted applications.'],
            ['week' => 1, 'title' => 'Weekly VICOBA Meeting - Week 9', 'attendanceRate' => 76, 'notes' => 'Loan approvals continue. Social fund report presented.', 'minutes' => 'David\'s loan approved (150,000 TSh). Social fund balance: 42,000 TSh. Two disbursements approved. Fine collection: 8,500 TSh.'],
            ['week' => 0, 'title' => 'Weekly VICOBA Meeting - Week 10', 'attendanceRate' => 85, 'notes' => 'Current week. All contributions on track. Multiple loan repayments received.', 'minutes' => 'Meeting opened at 14:00. All contributions confirmed. Loan repayments received from Neema (completed), Baraka, David, and Grace. Upcoming loan applications to be reviewed next week. Treasurer report presented. Meeting closed at 15:45.'],
        ];

        foreach ($meetingData as $data) {
            $meetingDate = Carbon::now()->subWeeks($data['week'])->startOfWeek()->addDays(2)->setTime(14, 0);
            $meeting = Meeting::create([
                'group_id' => $group->id,
                'title' => $data['title'],
                'meeting_date' => $meetingDate,
                'location' => 'Upendo Community Hall',
                'created_by' => $creatorId,
                'status' => 'completed',
                'notes' => $data['notes'],
                'minutes' => $data['minutes'],
            ]);
            $pastMeetings[] = $meeting;

            foreach ($memberIds as $userId) {
                $rand = rand(0, 100);
                $status = $rand < $data['attendanceRate'] ? 'present' : ($rand < 90 ? 'absent' : 'excused');
                Attendance::create([
                    'meeting_id' => $meeting->id,
                    'user_id' => $userId,
                    'status' => $status,
                ]);
            }
        }

        Meeting::create([
            'group_id' => $group->id,
            'title' => 'Weekly VICOBA Meeting - Upcoming',
            'meeting_date' => Carbon::now()->addWeek()->startOfWeek()->addDays(2)->setTime(14, 0),
            'location' => 'Upendo Community Hall',
            'created_by' => $creatorId,
            'status' => 'scheduled',
            'notes' => 'Regular weekly meeting. Agenda: contribution review, loan applications (Amina and Oscar pending), social fund report, quarterly review preparation.',
            'minutes' => null,
        ]);
    }
}
