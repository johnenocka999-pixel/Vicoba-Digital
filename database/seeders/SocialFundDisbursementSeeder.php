<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\SocialFundDisbursement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SocialFundDisbursementSeeder extends Seeder
{
    public function run(): void
    {
        SocialFundDisbursement::query()->delete();
        $group = Group::first();
        $chairperson = User::where('email', 'rehema@gmail.com')->first();
        $treasurer = User::where('email', 'asha@gmail.com')->first();

        // Completed - Neema (medical)
        $neema = User::where('email', 'neema@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $neema->id,
            'amount' => 50000,
            'purpose' => 'Medical emergency',
            'description' => 'Hospital bills for child who had malaria treatment',
            'beneficiary' => 'Neema Hassan',
            'status' => 'disbursed',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subMonths(6),
            'disbursed_by' => $treasurer->id,
            'disbursed_at' => now()->subMonths(6)->addDays(2),
        ]);

        // Completed - Grace (bereavement)
        $grace = User::where('email', 'grace@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $grace->id,
            'amount' => 40000,
            'purpose' => 'Bereavement support',
            'description' => 'Funeral expenses for family member',
            'beneficiary' => 'Grace Peter',
            'status' => 'disbursed',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subMonths(4),
            'disbursed_by' => $treasurer->id,
            'disbursed_at' => now()->subMonths(4)->addDays(1),
        ]);

        // Completed - Joseph (child school fees)
        $joseph = User::where('email', 'joseph@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $joseph->id,
            'amount' => 30000,
            'purpose' => 'School fees assistance',
            'description' => 'Emergency school fees for first term',
            'beneficiary' => 'Joseph Kimaro',
            'status' => 'disbursed',
            'approved_by' => $chairperson->id,
            'approved_at' => now()->subMonths(2),
            'disbursed_by' => $treasurer->id,
            'disbursed_at' => now()->subMonths(2)->addDays(3),
        ]);

        // Pending - Amina (medical)
        $amina = User::where('email', 'amina@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $amina->id,
            'amount' => 35000,
            'purpose' => 'Medical expenses',
            'description' => 'Pregnancy medical checkups and prenatal care',
            'beneficiary' => 'Amina Rashid',
            'status' => 'pending',
        ]);

        // Pending - Baraka (home repair)
        $baraka = User::where('email', 'baraka@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $baraka->id,
            'amount' => 25000,
            'purpose' => 'Home repair - storm damage',
            'description' => 'Roof repair after heavy rainstorm damaged property',
            'beneficiary' => 'Baraka John',
            'status' => 'pending',
        ]);

        // Rejected - David (business equipment)
        $david = User::where('email', 'david@gmail.com')->first();
        SocialFundDisbursement::create([
            'group_id' => $group->id,
            'user_id' => $david->id,
            'amount' => 60000,
            'purpose' => 'Business equipment',
            'description' => 'Purchase of farming equipment for agricultural business',
            'beneficiary' => 'David Mwangi',
            'status' => 'rejected',
            'rejected_by' => $chairperson->id,
            'rejected_at' => now()->subWeeks(2),
            'rejection_reason' => 'Amount exceeds social fund guidelines for non-emergency purposes. Consider applying for a group loan instead.',
        ]);

        // Rejected - Tumu (travel)
        $tumu = User::where('email', 'tumu@gmail.com')->first();
        if ($tumu) {
            SocialFundDisbursement::create([
                'group_id' => $group->id,
                'user_id' => $tumu->id,
                'amount' => 20000,
                'purpose' => 'Travel expenses',
                'description' => 'Travel to family event in another region',
                'beneficiary' => 'Tumu Daniel',
                'status' => 'rejected',
                'rejected_by' => $chairperson->id,
                'rejected_at' => now()->subWeeks(4),
                'rejection_reason' => 'Social fund is reserved for emergencies, bereavement, medical, and education purposes only.',
            ]);
        }
    }
}
