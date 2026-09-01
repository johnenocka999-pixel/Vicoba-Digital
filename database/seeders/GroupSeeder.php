<?php
namespace Database\Seeders;
use App\Models\Group;
use App\Models\User;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $groupCreated = Carbon::now()->subMonths(10)->startOfWeek();

        $group = Group::firstOrCreate(
            ['name' => 'Upendo VICOBA Group'],
            [
                'description' => 'A community savings group for Upendo neighborhood members. Focused on women empowerment and small business development.',
                'contribution_minimum' => 10000,
                'social_fund_amount' => 2000,
                'registration_fee' => 100000,
                'max_members' => 30,
                'interest_rate' => 10,
                'start_date' => $groupCreated,
                'status' => 'active',
            ]
        );
        $roleIds = [
            'chairperson' => Role::where('name', 'chairperson')->first()->id,
            'treasurer' => Role::where('name', 'treasurer')->first()->id,
            'secretary' => Role::where('name', 'secretary')->first()->id,
            'member' => Role::where('name', 'member')->first()->id,
        ];

        $officers = [
            ['email' => 'rehema@gmail.com', 'role_id' => $roleIds['chairperson']],
            ['email' => 'asha@gmail.com', 'role_id' => $roleIds['treasurer']],
            ['email' => 'juma@gmail.com', 'role_id' => $roleIds['secretary']],
        ];
        foreach ($officers as $officer) {
            $user = User::where('email', $officer['email'])->first();
            if ($user && ! $group->users()->where('user_id', $user->id)->exists()) {
                $group->users()->attach($user->id, [
                    'role_id' => $officer['role_id'],
                    'status' => 'active',
                    'joined_at' => $groupCreated,
                    'activated_at' => $groupCreated->copy()->addWeeks(2),
                ]);
            }
        }

        $earlyMembers = [
            'neema@gmail.com', 'baraka@gmail.com', 'amina@gmail.com', 'david@gmail.com',
            'grace@gmail.com', 'hussein@gmail.com', 'irene@gmail.com', 'joseph@gmail.com',
        ];
        $midMembers = [
            'khadija@gmail.com', 'leah@gmail.com', 'musa@gmail.com', 'naomi@gmail.com',
            'oscar@gmail.com', 'pendo@gmail.com',
        ];
        $lateMembers = [
            'salma@gmail.com', 'tumu@gmail.com', 'upendo@gmail.com', 'yusuph@gmail.com',
            'zainabu@gmail.com', 'salum@gmail.com',
        ];

        foreach ($earlyMembers as $email) {
            $user = User::where('email', $email)->first();
            if ($user && ! $group->users()->where('user_id', $user->id)->exists()) {
                $weeksAfter = rand(0, 2);
                $joinedAt = $groupCreated->copy()->addWeeks($weeksAfter);
                $group->users()->attach($user->id, [
                    'role_id' => $roleIds['member'],
                    'status' => 'active',
                    'joined_at' => $joinedAt,
                    'activated_at' => $joinedAt->copy()->addWeeks(1),
                ]);
            }
        }

        foreach ($midMembers as $email) {
            $user = User::where('email', $email)->first();
            if ($user && ! $group->users()->where('user_id', $user->id)->exists()) {
                $weeksAfter = rand(3, 6);
                $joinedAt = $groupCreated->copy()->addWeeks($weeksAfter);
                $group->users()->attach($user->id, [
                    'role_id' => $roleIds['member'],
                    'status' => 'active',
                    'joined_at' => $joinedAt,
                    'activated_at' => $joinedAt->copy()->addWeeks(1),
                ]);
            }
        }

        foreach ($lateMembers as $email) {
            $user = User::where('email', $email)->first();
            if ($user && ! $group->users()->where('user_id', $user->id)->exists()) {
                $weeksAfter = rand(7, 10);
                $joinedAt = $groupCreated->copy()->addWeeks($weeksAfter);
                $group->users()->attach($user->id, [
                    'role_id' => $roleIds['member'],
                    'status' => 'active',
                    'joined_at' => $joinedAt,
                    'activated_at' => $joinedAt->copy()->addWeeks(1),
                ]);
            }
        }
    }
}
