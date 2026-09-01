<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\LipaNambaPayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LipaNambaPaymentSeeder extends Seeder
{
    public function run(): void
    {
        LipaNambaPayment::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $members = [
            ['email' => 'neema@gmail.com', 'phone' => '+255754987123'],
            ['email' => 'baraka@gmail.com', 'phone' => '+255782456789'],
            ['email' => 'amina@gmail.com', 'phone' => '+255687123987'],
            ['email' => 'david@gmail.com', 'phone' => '+255754654321'],
            ['email' => 'grace@gmail.com', 'phone' => '+255782987654'],
            ['email' => 'hussein@gmail.com', 'phone' => '+255687321789'],
            ['email' => 'irene@gmail.com', 'phone' => '+255754321456'],
            ['email' => 'joseph@gmail.com', 'phone' => '+255782789123'],
            ['email' => 'khadija@gmail.com', 'phone' => '+255687654987'],
            ['email' => 'leah@gmail.com', 'phone' => '+255754123789'],
            ['email' => 'musa@gmail.com', 'phone' => '+255782456123'],
            ['email' => 'naomi@gmail.com', 'phone' => '+255687987321'],
            ['email' => 'oscar@gmail.com', 'phone' => '+255754654789'],
            ['email' => 'pendo@gmail.com', 'phone' => '+255782321456'],
            ['email' => 'salma@gmail.com', 'phone' => '+255687123654'],
            ['email' => 'tumu@gmail.com', 'phone' => '+255754987456'],
            ['email' => 'upendo@gmail.com', 'phone' => '+255782654123'],
            ['email' => 'yusuph@gmail.com', 'phone' => '+255687456789'],
            ['email' => 'zainabu@gmail.com', 'phone' => '+255754789321'],
            ['email' => 'salum@gmail.com', 'phone' => '+255782123789'],
        ];

        // Registration fee payments (one per member, paid at registration)
        foreach ($members as $i => $memberData) {
            $user = User::where('email', $memberData['email'])->first();
            if (! $user) continue;

            $weeksAfterStart = $i < 8 ? rand(0, 2) : ($i < 14 ? rand(3, 6) : rand(7, 10));
            $paidAt = Carbon::now()->subWeeks(22)->addWeeks($weeksAfterStart)->addDays(rand(0, 3));

            LipaNambaPayment::create([
                'user_id' => $user->id,
                'amount' => 100000,
                'reference' => 'REG-' . strtoupper(substr(uniqid(), -6)),
                'phone' => $memberData['phone'],
                'notes' => 'Registration fee payment via Lipa Namba',
                'paid_at' => $paidAt,
            ]);
        }

        // A few extra mobile money payments for contributions
        $extraPayments = [
            ['email' => 'neema@gmail.com', 'phone' => '+255754987123', 'amount' => 10000, 'notes' => 'Weekly contribution via M-Pesa', 'weeks_ago' => 2],
            ['email' => 'baraka@gmail.com', 'phone' => '+255782456789', 'amount' => 10000, 'notes' => 'Weekly contribution via Tigo Pesa', 'weeks_ago' => 1],
            ['email' => 'irene@gmail.com', 'phone' => '+255754321456', 'amount' => 2000, 'notes' => 'Social fund contribution via M-Pesa', 'weeks_ago' => 3],
            ['email' => 'grace@gmail.com', 'phone' => '+255782987654', 'amount' => 10000, 'notes' => 'Weekly contribution via M-Pesa', 'weeks_ago' => 1],
            ['email' => 'amina@gmail.com', 'phone' => '+255687123987', 'amount' => 2000, 'notes' => 'Social fund contribution via Airtel Money', 'weeks_ago' => 2],
        ];

        foreach ($extraPayments as $payment) {
            $user = User::where('email', $payment['email'])->first();
            if (! $user) continue;

            LipaNambaPayment::create([
                'user_id' => $user->id,
                'amount' => $payment['amount'],
                'reference' => 'PAY-' . strtoupper(substr(uniqid(), -6)),
                'phone' => $payment['phone'],
                'notes' => $payment['notes'],
                'paid_at' => Carbon::now()->subWeeks($payment['weeks_ago'])->addDays(rand(1, 4)),
            ]);
        }
    }
}
