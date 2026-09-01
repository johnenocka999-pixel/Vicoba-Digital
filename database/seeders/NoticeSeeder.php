<?php
namespace Database\Seeders;
use App\Models\Group;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        Notice::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $secretary = User::where('email', 'juma@gmail.com')->first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();

        $notices = [
            [
                'group_id' => $group->id,
                'user_id' => $chairperson?->id ?? 1,
                'title' => 'Ukumbusho wa Malipo ya Mikopo',
                'content' => "Hii ni ukumbusho kwamba malipo yote ya mikopo yanapaswa kufanywa kila Jumamosi wakati wa mikutano ya kila wiki. Wanachama wote waliopo na mikopo inayolipwa wanahimizwa kulipa deni lao ili kuepuka faini.\n\nMikopo inayolipwa sasa hivi: 3\nMalipo yaliyochukua muda: 2\n\nAsanteni kwa ushirikiano wenu.",
                'priority' => 'urgent',
                'published_at' => now()->subDay(),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $secretary?->id ?? 1,
                'title' => 'Mkutano Mkuu wa Robo Mwaka',
                'content' => "Kwa heshima na utu, tunawarifu wanachama wote kwamba mkutano wetu mkuu wa robo mwaka utafanyika tarehe 23 Agosti 2026 saa 4:00 asubuhi katika Ukumbi wa Jamii wa Upendo.\n\nAjenda:\n1. Mapitio ya utendaji wa kikundi (miezi 10)\n2. Taarifa za mikopo\n3. Ripoti ya fedha ya jamii\n4. Utaguzi wa kamati\n5. Mapendekezo ya kuongeza michango\n\nHudhuria ni lazima kwa wanachama wote.",
                'priority' => 'important',
                'published_at' => now()->subDays(5),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $treasurer?->id ?? 1,
                'title' => 'Ripoti ya Fedha - Julai 2026',
                'content' => "Muhtasari wa fedha wa mwezi:\n\nMichango Jumla: 4,400,000 TSh\nMikopo Ilivyotolewa: 650,000 TSh\nMalipo ya Mikopo: 388,000 TSh\nSalio la Fedha ya Jamii: 310,000 TSh\nFaini Zilizokusanywa: 18,500 TSh\nMikopo Inayolipwa: 327,000 TSh\n\nRipoti kamili ipo ofisini kwa katibu.",
                'priority' => 'normal',
                'published_at' => now()->subDays(8),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $secretary?->id ?? 1,
                'title' => 'Mapokezi ya Wanachama Wapya',
                'content' => "Tunawakaribisha wanachama wetu 6 wapya walioungana nasi katika miezi michache iliyopita! Tafadhali wasiliana na katibu kwa nyaraka za uongozi na kadi zenu za uanachama.\n\nMajukumu ya uongozi yatafanyika baada ya mikutano ya kila wiki siku ya Jumamosi.\n\nWanachama wapya: Salma, Tumu, Upendo, Yusuph, Zainabu, Salum.",
                'priority' => 'normal',
                'published_at' => now()->subWeeks(2),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $secretary?->id ?? 1,
                'title' => 'Mapendekezo ya Kuongeza Michango',
                'content' => "Pendekezo limetolewa la kupitia michango yetu ya kila wiki kutoka 10,000 TSh hadi 12,500 TSh kuanzia robo mwaka ijayo.\n\nSababu:\n- Mahitaji makubwa ya mikopo\n- Ombi la fedha ya jamii linapungua\n- Kubadilika kwa bei za bidhaa\n\nWanachama wote wanahimizwa kuhudhuria mkutano ujao kujadili na kupiga kura juu ya pendekezo hili.",
                'priority' => 'important',
                'published_at' => '2026-07-27 10:00:00',
            ],
            [
                'group_id' => $group->id,
                'user_id' => $chairperson?->id ?? 1,
                'title' => 'Kupitia upya Katiba ya Kila Mwaka',
                'content' => "Kama inavyotajwa katiba yetu, tutaanza kupitia upya kanuni za kikundi mwezi ujao.\n\nMambo ya kupitia upya:\n1. Viwango vya riba kwa mikopo\n2. Muundo wa faini\n3. Kiwango cha juu zaidi cha mikopo\n4. Ratiba ya mikutano\n\nWanachama wote wanahimizwa kuwasilisha mapendekezo yao kwa katibu kabla ya mkutano wa kupitia upya.",
                'priority' => 'normal',
                'published_at' => now()->subWeeks(4),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $treasurer?->id ?? 1,
                'title' => 'Muhtasari wa Uhifadhi - Mwaka 2026',
                'content' => "Kwa wanachama wote,\n\nKama tunakaribia kufikia miezi 10 ya uendeshaji, hapa kuna muhtasari wa uhifadhi wetu:\n\nJumla ya uhifadhi wa kikundi: 3,850,000 TSh\nWastani kwa kila mwanachama: 175,000 TSh\nMalengo ya uhifadhi yaliyofikiwa: 3 kati ya 12\n\nHongera kwa wale waliokamilisha malengo yao! Endeleeni kufanya vizuri.",
                'priority' => 'normal',
                'published_at' => now()->subWeeks(6),
            ],
            [
                'group_id' => $group->id,
                'user_id' => $secretary?->id ?? 1,
                'title' => 'Ratiba: Mafunzo ya Kifedha',
                'content' => 'Taarifa: Tunaandaa mafunzo ya kifedha kwa wanachama wote mwezi Septemba 2026. Maelezo zaidi yatafuata baadaye.',
                'priority' => 'normal',
                'published_at' => null,
            ],
        ];

        foreach ($notices as $n) {
            Notice::create($n);
        }
    }
}
