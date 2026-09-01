<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\JoinRequest;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JoinRequestSeeder extends Seeder
{
    public function run(): void
    {
        JoinRequest::query()->delete();
        $group = Group::first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $memberRole = Role::where('name', 'member')->first();

        // APPROVED - Reagan Seth (joined recently)
        $reagan = User::firstOrCreate(
            ['email' => 'reagan@gmail.com'],
            ['name' => 'Reagan Seth', 'phone' => '+255754321654', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $reagan->roles()->syncWithoutDetaching($memberRole);
        JoinRequest::create([
            'user_id' => $reagan->id,
            'group_id' => $group->id,
            'status' => 'approved',
            'registration_fee' => 100000,
            'backpay_amount' => 30000,
            'total_amount' => 130000,
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subDays(12),
            'notes' => 'Payment confirmed. Backpay for 3 weeks of missed contributions.',
        ]);

        // PENDING - Temina Omary (waiting for approval)
        $temina = User::firstOrCreate(
            ['email' => 'temina@gmail.com'],
            ['name' => 'Temina Omary', 'phone' => '+255687987123', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $temina->roles()->syncWithoutDetaching($memberRole);
        JoinRequest::create([
            'user_id' => $temina->id,
            'group_id' => $group->id,
            'status' => 'pending',
            'registration_fee' => 100000,
            'backpay_amount' => 0,
            'total_amount' => 100000,
        ]);

        // PENDING - Baraka Mwakasege (another pending)
        $barakaM = User::firstOrCreate(
            ['email' => 'barakam@gmail.com'],
            ['name' => 'Baraka Mwakasege', 'phone' => '+255782654321', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $barakaM->roles()->syncWithoutDetaching($memberRole);
        JoinRequest::create([
            'user_id' => $barakaM->id,
            'group_id' => $group->id,
            'status' => 'pending',
            'registration_fee' => 100000,
            'backpay_amount' => 20000,
            'total_amount' => 120000,
        ]);

        // REJECTED - Fake User (rejected last month)
        $fake = User::firstOrCreate(
            ['email' => 'fake@gmail.com'],
            ['name' => 'Fake User', 'phone' => '+255754654987', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $fake->roles()->syncWithoutDetaching($memberRole);
        JoinRequest::create([
            'user_id' => $fake->id,
            'group_id' => $group->id,
            'status' => 'rejected',
            'registration_fee' => 100000,
            'backpay_amount' => 0,
            'total_amount' => 100000,
            'rejected_by' => $chairperson->id,
            'rejected_at' => now()->subWeeks(3),
            'rejection_reason' => 'Incomplete documentation - missing national ID copy and passport photo.',
        ]);

        // REJECTED - Another rejected application
        $rejected2 = User::firstOrCreate(
            ['email' => 'rejected2@gmail.com'],
            ['name' => 'James Mwamba', 'phone' => '+255687321789', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $rejected2->roles()->syncWithoutDetaching($memberRole);
        JoinRequest::create([
            'user_id' => $rejected2->id,
            'group_id' => $group->id,
            'status' => 'rejected',
            'registration_fee' => 100000,
            'backpay_amount' => 0,
            'total_amount' => 100000,
            'rejected_by' => $chairperson->id,
            'rejected_at' => now()->subWeeks(6),
            'rejection_reason' => 'Does not reside within the group catchment area. Refer to Kinondoni group.',
        ]);
    }
}
