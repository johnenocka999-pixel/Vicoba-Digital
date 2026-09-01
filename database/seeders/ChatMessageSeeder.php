<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\ChatMessageReaction;
use App\Models\Group;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ChatMessageSeeder extends Seeder
{
    public function run(): void
    {
        ChatMessageReaction::query()->delete();
        ChatMessage::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $members = $group->users->keyBy('id');
        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();
        $secretary = User::where('email', 'juma@gmail.com')->first();
        $neema = User::where('email', 'neema@gmail.com')->first();
        $baraka = User::where('email', 'baraka@gmail.com')->first();
        $amina = User::where('email', 'amina@gmail.com')->first();
        $david = User::where('email', 'david@gmail.com')->first();
        $grace = User::where('email', 'grace@gmail.com')->first();
        $hussein = User::where('email', 'hussein@gmail.com')->first();
        $irene = User::where('email', 'irene@gmail.com')->first();
        $musa = User::where('email', 'musa@gmail.com')->first();
        $khadija = User::where('email', 'khadija@gmail.com')->first();

        $messages = [
            // Week 10 - recent
            ['user_id' => $chairperson->id, 'message' => 'Habari za asubuhi wanachama wote! Mkutano wa leo unaanza saa 2:00 asubuhi. Tafadhali hakikisha mmejiandaa na michango yenu.', 'minutes_ago' => 45],
            ['user_id' => $treasurer->id, 'message' => 'Ninafurahi kutoa taarifa kwamba michango ya wiki hii imekamilika. Asanteni kwa ushirikiano wenu.', 'minutes_ago' => 40],
            ['user_id' => $neema->id, 'message' => 'Nashukuru kwa taarifa hizi. Je, kuna mtu ana deni la mkopo bado? Nataka nikamilike na yangu.', 'minutes_ago' => 35],
            ['user_id' => $baraka->id, 'message' => 'Ndio, mimi bado ninalipia mkopo wangu. Nitajaribu kulipa wiki hii.', 'minutes_ago' => 30],
            ['user_id' => $grace->id, 'message' => 'Mimi pia ninalipa deni. Jana nililipa sehemu. Nitakamilisha leo.', 'minutes_ago' => 25],
            ['user_id' => $david->id, 'message' => 'Habari za asubuhi! Je, mtu yeyote anajua lini tutapokea ripoti ya kifedha ya mwezi huu?', 'minutes_ago' => 20],
            ['user_id' => $secretary->id, 'message' => 'Ripoti ya kifedha italetwa katika mkutano wa leo. Tafadhali fikiria maswali yoyote mlayo nayo.', 'minutes_ago' => 18],
            ['user_id' => $amina->id, 'message' => 'Mimi ninaombwa mkopo wa kuanzisha biashara ya ushonaji. Je, muda gani unachukua kusindika ombi?', 'minutes_ago' => 15],
            ['user_id' => $chairperson->id, 'message' => 'Ombi la mkopo linachukua wiki 1 hadi 2 kusindika. Wasiliana na mwekunzi wa fedha baada ya kukamilisha fomu.', 'minutes_ago' => 12],
            ['user_id' => $hussein->id, 'message' => 'Ninashauri wote mliopo na madeni mpate haraka. Faini za ucheleweshaji zinaongezeka kila wiki.', 'minutes_ago' => 10],
            ['user_id' => $irene->id, 'message' => 'Asante kwa ushauri. Nitaangalia namna ya kuharakisha malipo yangu.', 'minutes_ago' => 8],
            ['user_id' => $khadija->id, 'message' => 'Je, mtu yeyote ana habari kuhusu mkutano wa robo mwaka? Nataka nijue muda na mahali.', 'minutes_ago' => 6],
            ['user_id' => $secretary->id, 'message' => 'Mkutano wa robo mwaka utafanyika tarehe 23 Agosti 2026 saa 4:00 asubuhi. Utakuwa katika Ukumbi wa Jamii wa Upendo.', 'minutes_ago' => 5],
            ['user_id' => $musa->id, 'message' => 'Nimepata taarifa hii. Nitahudhuria. Asanteni kwa kuandaa.', 'minutes_ago' => 4],
            ['user_id' => $neema->id, 'message' => 'Kila la heri wanachama! Tushirikiane ili kikundi chetu kiendelee kuwa imara. Mungu awabariki.', 'minutes_ago' => 2],
        ];

        $chatMessages = [];
        foreach ($messages as $msg) {
            $chatMessages[] = ChatMessage::create([
                'group_id' => $group->id,
                'user_id' => $msg['user_id'],
                'message' => $msg['message'],
                'created_at' => now()->subMinutes($msg['minutes_ago']),
                'updated_at' => now()->subMinutes($msg['minutes_ago']),
            ]);
        }

        // Add some reactions to recent messages
        $reactions = [
            ['message_index' => 0, 'user_ids' => [$neema->id, $baraka->id, $amina->id, $david->id], 'reaction' => '👍'],
            ['message_index' => 1, 'user_ids' => [$chairperson->id, $secretary->id], 'reaction' => '👍'],
            ['message_index' => 4, 'user_ids' => [$chairperson->id, $treasurer->id], 'reaction' => '👍'],
            ['message_index' => 13, 'user_ids' => [$chairperson->id, $secretary->id, $neema->id], 'reaction' => '👍'],
            ['message_index' => 14, 'user_ids' => [$baraka->id, $david->id, $grace->id, $irene->id, $musa->id], 'reaction' => '❤️'],
        ];

        foreach ($reactions as $r) {
            if (isset($chatMessages[$r['message_index']])) {
                foreach ($r['user_ids'] as $userId) {
                    ChatMessageReaction::create([
                        'chat_message_id' => $chatMessages[$r['message_index']]->id,
                        'user_id' => $userId,
                        'reaction' => $r['reaction'],
                    ]);
                }
            }
        }
    }
}
