<?php
namespace Database\Seeders;
use App\Models\Contribution;
use App\Models\User;
use App\Models\Group;
use Illuminate\Database\Seeder;
class ContributionSeeder extends Seeder
{
    public function run(): void
    {
        Contribution::query()->delete();
        $group = Group::first();
        $members = $group->users;
        $totalWeeks = 22;
        $groupCreated = \Carbon\Carbon::parse($group->start_date);

        for ($week = 0; $week < $totalWeeks; $week++) {
            $weekDate = now()->subWeeks($totalWeeks - $week)->startOfWeek();
            if ($weekDate->lessThan($groupCreated)) continue;

            $contributionDate = $weekDate->copy()->addDays(rand(1, 4))->setTime(rand(9, 17), rand(0, 59));

            foreach ($members as $user) {
                $pivot = $user->pivot;
                $joinedAt = $pivot && isset($pivot->joined_at) ? \Carbon\Carbon::parse($pivot->joined_at) : $groupCreated;
                if ($contributionDate->copy()->startOfDay()->lessThan($joinedAt->copy()->startOfDay())) continue;

                $rand = rand(1, 100);

                if ($rand <= 80) {
                    Contribution::create([
                        'group_id' => $group->id,
                        'user_id' => $user->id,
                        'amount' => $group->contribution_minimum,
                        'type' => 'weekly',
                        'status' => 'confirmed',
                        'transaction_date' => $contributionDate,
                        'notes' => null,
                    ]);
                } elseif ($rand <= 92) {
                    $lateDays = rand(2, 5);
                    Contribution::create([
                        'group_id' => $group->id,
                        'user_id' => $user->id,
                        'amount' => $group->contribution_minimum,
                        'type' => 'weekly',
                        'status' => 'confirmed',
                        'transaction_date' => $contributionDate->copy()->addDays($lateDays),
                        'notes' => 'Late payment - submitted ' . $lateDays . ' days after deadline',
                    ]);
                }

                if ($week % 2 === 0 && $rand <= 85) {
                    Contribution::create([
                        'group_id' => $group->id,
                        'user_id' => $user->id,
                        'amount' => $group->social_fund_amount,
                        'type' => 'social_fund',
                        'status' => 'confirmed',
                        'transaction_date' => $contributionDate,
                        'notes' => null,
                    ]);
                }
            }
        }
    }
}
