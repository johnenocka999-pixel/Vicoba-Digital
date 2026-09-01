<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Group;
use App\Models\PersonalMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        PersonalMessage::query()->delete();
        Conversation::query()->delete();

        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();
        $secretary = User::where('email', 'juma@gmail.com')->first();
        $neema = User::where('email', 'neema@gmail.com')->first();
        $baraka = User::where('email', 'baraka@gmail.com')->first();
        $amina = User::where('email', 'amina@gmail.com')->first();
        $david = User::where('email', 'david@gmail.com')->first();
        $grace = User::where('email', 'grace@gmail.com')->first();
        $hussein = User::where('email', 'hussein@gmail.com')->first();

        $conversations = [
            // Conversation 1: Chairperson and Treasurer - financial discussion
            [
                'user_one' => $chairperson,
                'user_two' => $treasurer,
                'messages' => [
                    ['sender' => 'user_one', 'message' => 'Habari Asha, je ripoti ya fedha ya wiki hii iko tayari?', 'minutes_ago' => 120],
                    ['sender' => 'user_two', 'message' => 'Habari Rehema. Ndio, nimeikamilisha. Michango jumla ni 4,400,000 TSh. Mikopo inayolipwa ni 327,000 TSh.', 'minutes_ago' => 115],
                    ['sender' => 'user_one', 'message' => 'Vizuri sana. Je, kuna madeni ya faini bado? Nataka tuyaangalie katika mkutano wa leo.', 'minutes_ago' => 110],
                    ['sender' => 'user_two', 'message' => 'Ndiyo, kuna faini 6 zilizosalia ambazo hazijalipwa. Jumla ni 8,500 TSh. Nitaziletea orodha kamili.', 'minutes_ago' => 105],
                    ['sender' => 'user_one', 'message' => 'Sawa. Pia tafadhali andaa taarifa kuhusu maombi ya mkopo ya Amina na Oscar. Tutayajadili leo.', 'minutes_ago' => 100],
                ],
            ],
            // Conversation 2: Secretary and Chairperson - meeting planning
            [
                'user_one' => $secretary,
                'user_two' => $chairperson,
                'messages' => [
                    ['sender' => 'user_one', 'message' => 'Mheshimiwa Mwenyekiti, nimeandaa ajenda ya mkutano wa leo. Nipe ruhusa niwasilishe.', 'minutes_ago' => 90],
                    ['sender' => 'user_two', 'message' => 'Karibu Juma. Niambie kwanza, ni mambo gani yako kwenye ajenda?', 'minutes_ago' => 85],
                    ['sender' => 'user_one', 'message' => 'Kuna mambo 6: ukusanyaji wa michango, malipo ya mikopo, maombi ya mikopo ripoti ya fedha, faini, na kupanga mkutano wa robo mwaka.', 'minutes_ago' => 80],
                    ['sender' => 'user_two', 'message' => 'Vizuri. Pia ongea kuhusu kampeni ya kuongeza michango. Tunaangalia kuongeza kutoka 10,000 hadi 12,500 TSh.', 'minutes_ago' => 75],
                    ['sender' => 'user_one', 'message' => 'Sawa nitaiongeza kwenye ajenda. Asante mheshimiwa.', 'minutes_ago' => 70],
                ],
            ],
            // Conversation 3: Neema and Grace - personal/support
            [
                'user_one' => $neema,
                'user_two' => $grace,
                'messages' => [
                    ['sender' => 'user_one', 'message' => 'Habari Grace, nisaidie tafadhali. Je, wewe ulilipa deni lako la mkopo wiki gani iliyopita?', 'minutes_ago' => 60],
                    ['sender' => 'user_two', 'message' => 'Habari Neema. Ndiyo, nililipa wiki ya tano. Nililipa 33,000 TSh.', 'minutes_ago' => 55],
                    ['sender' => 'user_one', 'message' => 'Nashukuru. Mimi nilimaliza kulipa wiki iliyopita. Furaha kubwa!', 'minutes_ago' => 50],
                    ['sender' => 'user_two', 'message' => 'Hongera! Sasa nipo huru. Nacho kinalipia sasa. Natamani nikimaliza haraka.', 'minutes_ago' => 45],
                    ['sender' => 'user_one', 'message' => 'Utamaliza haraka, usijali. Mungu atatusaidia sote. Tukutane katika mkutano leo.', 'minutes_ago' => 40],
                ],
            ],
            // Conversation 4: David and Hussein - loan discussion
            [
                'user_one' => $david,
                'user_two' => $hussein,
                'messages' => [
                    ['sender' => 'user_one', 'message' => 'Habari Hussein, nimeona ulilipia sehemu ya deni lako wiki hii. Vizuri!', 'minutes_ago' => 35],
                    ['sender' => 'user_two', 'message' => 'Habari David. Ndio, nilijaribu kulipa haraka. Faini ni nyingi sana ukichelewa.', 'minutes_ago' => 30],
                    ['sender' => 'user_one', 'message' => 'Kweli. Mimi pia ninalipia polepole. Je, unajua kama kuna mtu anataka kuwa mdhamini wa mkopo?', 'minutes_ago' => 25],
                    ['sender' => 'user_two', 'message' => 'Nafikiri Naomi amekubali kuwa mdhamini wangu. Lakini Khadija bado hajajibu.', 'minutes_ago' => 20],
                    ['sender' => 'user_one', 'message' => 'Nafikiri utapata mdhamini. Usijali sana. Tukutane leo tujadili zaidi.', 'minutes_ago' => 15],
                ],
            ],
            // Conversation 5: Amina and Chairperson - loan application
            [
                'user_one' => $amina,
                'user_two' => $chairperson,
                'messages' => [
                    ['sender' => 'user_one', 'message' => 'Habari Mwenyekiti. Nimekuja kuulizia kuhusu ombi langu la mkopo. Je, limefanyiwa kazi?', 'minutes_ago' => 25],
                    ['sender' => 'user_two', 'message' => 'Habari Amina. Ndio, ombi lako limewasilishwa. Tunaangalia sasa hivi.', 'minutes_ago' => 22],
                    ['sender' => 'user_one', 'message' => 'Asante sana. Ninahitaji mashine ya ushonaji kuanzisha biashara yangu.', 'minutes_ago' => 18],
                    ['sender' => 'user_two', 'message' => 'Naelewa. Tafadhali hakikisha una mdhamini wawili watakaothibitisha. Ndio taratibu za kikundi.', 'minutes_ago' => 15],
                    ['sender' => 'user_one', 'message' => 'Sawa nitafuta mdhamini wawili. Asante kwa mwongozo wako.', 'minutes_ago' => 12],
                ],
            ],
        ];

        foreach ($conversations as $convData) {
            $userOne = $convData['user_one'];
            $userTwo = $convData['user_two'];

            $conversation = Conversation::create([
                'user_one_id' => $userOne->id,
                'user_two_id' => $userTwo->id,
            ]);

            $lastMessage = null;
            foreach ($convData['messages'] as $msg) {
                $sender = $msg['sender'] === 'user_one' ? $userOne : $userTwo;
                $isLast = $msg === end($convData['messages']);

                $message = PersonalMessage::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $sender->id,
                    'message' => $msg['message'],
                    'is_read' => $isLast ? false : true,
                    'read_at' => $isLast ? null : now()->subMinutes(rand(1, 5)),
                    'created_at' => now()->subMinutes($msg['minutes_ago']),
                    'updated_at' => now()->subMinutes($msg['minutes_ago']),
                ]);

                $lastMessage = $message;
            }

            if ($lastMessage) {
                $conversation->update([
                    'last_message_id' => $lastMessage->id,
                    'last_message_at' => $lastMessage->created_at,
                ]);
            }
        }
    }
}
