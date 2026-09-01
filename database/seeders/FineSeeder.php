<?php

namespace Database\Seeders;

use App\Models\Fine;
use App\Models\Group;
use App\Models\GroupMember;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FineSeeder extends Seeder
{
    public function run(): void
    {
        Fine::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $memberIds = GroupMember::where('group_id', $group->id)->where('status', 'active')->pluck('user_id');

        $fineTemplates = [
            ['type' => 'late_contribution', 'reason' => 'Late weekly contribution payment', 'amount' => 500],
            ['type' => 'late_contribution', 'reason' => 'Late contribution without prior notice', 'amount' => 500],
            ['type' => 'late_contribution', 'reason' => 'Missed weekly contribution deadline', 'amount' => 500],
            ['type' => 'missed_meeting', 'reason' => 'Absent from weekly meeting without excuse', 'amount' => 1000],
            ['type' => 'missed_meeting', 'reason' => 'Missed scheduled group meeting', 'amount' => 1000],
            ['type' => 'missed_meeting', 'reason' => 'Absent from quarterly meeting', 'amount' => 1500],
            ['type' => 'late_loan', 'reason' => 'Late loan repayment installment', 'amount' => 2000],
            ['type' => 'late_loan', 'reason' => 'Overdue loan repayment - more than 7 days late', 'amount' => 2500],
            ['type' => 'late_loan', 'reason' => 'Repeated late loan repayment', 'amount' => 3000],
        ];

        $finesCreated = 0;
        foreach ($memberIds as $userId) {
            $numFines = rand(1, 3);
            for ($i = 0; $i < $numFines && $finesCreated < 45; $i++) {
                $template = $fineTemplates[array_rand($fineTemplates)];
                $daysAgo = rand(2, 60);
                $isPaid = rand(0, 100) < 45;
                $paidAt = $isPaid ? Carbon::now()->subDays(rand(1, max(1, $daysAgo - 1))) : null;

                Fine::create([
                    'group_id' => $group->id,
                    'user_id' => $userId,
                    'type' => $template['type'],
                    'amount' => $template['amount'],
                    'status' => $isPaid ? 'paid' : 'pending',
                    'reason' => $template['reason'],
                    'paid_at' => $paidAt,
                    'created_at' => Carbon::now()->subDays($daysAgo),
                    'updated_at' => Carbon::now()->subDays($daysAgo),
                ]);

                $finesCreated++;
            }
        }
    }
}
