<?php

namespace Database\Seeders;

use App\Models\Meeting;
use App\Models\MeetingAgendaItem;
use App\Models\MeetingActionTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MeetingAgendaSeeder extends Seeder
{
    public function run(): void
    {
        MeetingActionTask::query()->delete();
        MeetingAgendaItem::query()->delete();
        $secretary = User::where('email', 'juma@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();

        $meeting = Meeting::where('status', 'completed')
            ->orderBy('meeting_date', 'desc')
            ->first();

        if (! $meeting) return;

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Ukusanyaji wa Michango ya Kila Wiki',
            'description' => 'Ukusanyaji na uthibitishaji wa michango ya kila wiki kutoka kwa wanachama wote. Lengo: 230,000 TSh.',
            'order' => 1,
            'duration_minutes' => 20,
            'status' => 'discussed',
        ]);

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Usindikaji wa Malipo ya Mikopo',
            'description' => 'Kurekodi malipo ya mikopo kutoka kwa David, Grace, na Hussein. Kuthibitisha mabaki.',
            'order' => 2,
            'duration_minutes' => 25,
            'status' => 'discussed',
        ]);

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Mapitio ya Maombi ya Mikopo',
            'description' => 'Kupitia maombi ya mikopo kutoka Amina (150,000 TSh) na Oscar (180,000 TSh). Kutathmini sifa na dhamana.',
            'order' => 3,
            'duration_minutes' => 30,
            'status' => 'discussed',
        ]);

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Ripoti ya Fedha ya Jamii',
            'description' => 'Kupitia salio la fedha ya jamii (310,000 TSh). Kujadili maombi ya usambazaji yaliyosubiriwa kutoka Amina na Baraka.',
            'order' => 4,
            'duration_minutes' => 15,
            'status' => 'discussed',
        ]);

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Ripoti ya Faini',
            'description' => 'Ripoti ya faini zilizobaki. 18,500 TSh zimekusanywa mwezi huu. Wanachama 2 wana faini zinazosubiriwa.',
            'order' => 5,
            'duration_minutes' => 10,
            'status' => 'discussed',
        ]);

        MeetingAgendaItem::create([
            'meeting_id' => $meeting->id,
            'title' => 'Kupanga Mkutano wa Robo Mwaka',
            'description' => 'Kujadili maandalizi ya mkutano mkuu wa roo mwaka ujao. Kugawa majukumu.',
            'order' => 6,
            'duration_minutes' => 15,
            'status' => 'discussed',
        ]);

        MeetingActionTask::create([
            'meeting_id' => $meeting->id,
            'assigned_to' => $secretary->id,
            'title' => 'Kupakia risiti za mkutano',
            'description' => 'Katibu apakie na ukamilishe risiti za mkutano ndani ya siku 2.',
            'due_date' => Carbon::now()->addDays(2),
            'status' => 'pending',
        ]);

        MeetingActionTask::create([
            'meeting_id' => $meeting->id,
            'assigned_to' => $treasurer->id,
            'title' => 'Kuandaa ripoti ya fedha',
            'description' => 'Mwekunzi wa fedha aandaa ripoti kamili ya fedha kwa mkutano wa robo mwaka.',
            'due_date' => Carbon::now()->addWeeks(2),
            'status' => 'pending',
        ]);

        MeetingActionTask::create([
            'meeting_id' => $meeting->id,
            'assigned_to' => $chairperson->id,
            'title' => 'Kupitia maombi ya mikopo',
            'description' => 'Mwenyekiti apitie na afanye uamuzi kuhusu maombi ya mikopo ya Amina na Oscar.',
            'due_date' => Carbon::now()->addDays(5),
            'status' => 'pending',
        ]);

        MeetingActionTask::create([
            'meeting_id' => $meeting->id,
            'assigned_to' => $secretary->id,
            'title' => 'Kutuma barua za mkutano wa robo mwaka',
            'description' => 'Katibu atume barua rasmi za mkutano wa robo mwaka kwa wanachama wote.',
            'due_date' => Carbon::now()->addDays(7),
            'status' => 'pending',
        ]);
    }
}
