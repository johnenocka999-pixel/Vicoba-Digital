<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class WithdrawalRequestSeeder extends Seeder
{
    public function run(): void
    {
        WithdrawalRequest::query()->delete();
        $group = Group::first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();

        // Completed - Musa (medical)
        $musa = User::where('email', 'musa@gmail.com')->first();
        WithdrawalRequest::create([
            'group_id' => $group->id,
            'user_id' => $musa->id,
            'amount' => 50000,
            'status' => 'approved',
            'notes' => 'Medical expenses - family hospital bills',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subMonths(3),
        ]);

        // Completed - Salma (personal)
        $salma = User::where('email', 'salma@gmail.com')->first();
        WithdrawalRequest::create([
            'group_id' => $group->id,
            'user_id' => $salma->id,
            'amount' => 35000,
            'status' => 'approved',
            'notes' => 'School uniform purchase for children',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subMonths(1),
        ]);

        // Pending - Grace (emergency)
        $grace = User::where('email', 'grace@gmail.com')->first();
        WithdrawalRequest::create([
            'group_id' => $group->id,
            'user_id' => $grace->id,
            'amount' => 80000,
            'status' => 'pending',
            'notes' => 'Personal emergency - urgent family matter',
        ]);

        // Pending - Pendo (home improvement)
        $pendo = User::where('email', 'pendo@gmail.com')->first();
        WithdrawalRequest::create([
            'group_id' => $group->id,
            'user_id' => $pendo->id,
            'amount' => 45000,
            'status' => 'pending',
            'notes' => 'Kitchen renovation materials',
        ]);

        // Rejected - Upendo (non-emergency)
        $upendo = User::where('email', 'upendo@gmail.com')->first();
        WithdrawalRequest::create([
            'group_id' => $group->id,
            'user_id' => $upendo->id,
            'amount' => 100000,
            'status' => 'rejected',
            'notes' => 'Vacation travel expenses',
            'rejected_by' => $chairperson->id,
            'rejected_at' => now()->subWeeks(4),
            'rejection_reason' => 'Withdrawal requests are limited to emergency purposes. Vacation travel does not qualify.',
        ]);
    }
}
