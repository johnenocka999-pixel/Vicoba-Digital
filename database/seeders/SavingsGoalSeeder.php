<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\SavingsGoal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SavingsGoalSeeder extends Seeder
{
    public function run(): void
    {
        SavingsGoal::query()->delete();
        $group = Group::first();
        if (! $group) return;

        $goals = [
            ['email' => 'neema@gmail.com', 'name' => 'School fees fund - children secondary', 'target' => 500000, 'current' => 420000, 'deadline' => Carbon::now()->addMonths(2), 'status' => 'active'],
            ['email' => 'baraka@gmail.com', 'name' => 'Shop restocking capital', 'target' => 800000, 'current' => 800000, 'deadline' => Carbon::now()->subMonths(1), 'status' => 'completed'],
            ['email' => 'amina@gmail.com', 'name' => 'Industrial sewing machine', 'target' => 1200000, 'current' => 950000, 'deadline' => Carbon::now()->addMonths(1), 'status' => 'active'],
            ['email' => 'david@gmail.com', 'name' => 'Medical emergency reserve', 'target' => 300000, 'current' => 300000, 'deadline' => Carbon::now()->subMonths(2), 'status' => 'completed'],
            ['email' => 'grace@gmail.com', 'name' => 'Home improvement - kitchen extension', 'target' => 600000, 'current' => 180000, 'deadline' => Carbon::now()->addMonths(3), 'status' => 'active'],
            ['email' => 'hussein@gmail.com', 'name' => 'Tailoring shop expansion', 'target' => 400000, 'current' => 320000, 'deadline' => Carbon::now()->addMonths(1), 'status' => 'active'],
            ['email' => 'irene@gmail.com', 'name' => 'Children university fees', 'target' => 2000000, 'current' => 780000, 'deadline' => Carbon::now()->addMonths(6), 'status' => 'active'],
            ['email' => 'joseph@gmail.com', 'name' => 'Motorcycle for boda-boda', 'target' => 1500000, 'current' => 1100000, 'deadline' => Carbon::now()->addMonths(2), 'status' => 'active'],
            ['email' => 'khadija@gmail.com', 'name' => 'Livestock purchase - goat herd', 'target' => 350000, 'current' => 350000, 'deadline' => Carbon::now()->subWeeks(3), 'status' => 'completed'],
            ['email' => 'musa@gmail.com', 'name' => 'Fish trading business startup', 'target' => 500000, 'current' => 95000, 'deadline' => Carbon::now()->addMonths(4), 'status' => 'active'],
            ['email' => 'naomi@gmail.com', 'name' => 'Solar panel for home', 'target' => 800000, 'current' => 450000, 'deadline' => Carbon::now()->addMonths(3), 'status' => 'active'],
            ['email' => 'oscar@gmail.com', 'name' => 'Dairy cow purchase', 'target' => 1800000, 'current' => 600000, 'deadline' => Carbon::now()->addMonths(5), 'status' => 'active'],
        ];

        foreach ($goals as $goal) {
            $user = User::where('email', $goal['email'])->first();
            if (! $user) continue;

            SavingsGoal::create([
                'group_id' => $group->id,
                'user_id' => $user->id,
                'name' => $goal['name'],
                'target_amount' => $goal['target'],
                'current_amount' => $goal['current'],
                'deadline' => $goal['deadline'],
                'status' => $goal['status'],
            ]);
        }
    }
}
