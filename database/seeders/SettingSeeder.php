<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'org_name' => 'Upendo VICOBA Group',
            'org_address' => 'Upendo Neighborhood, Dar es Salaam, Tanzania',
            'org_phone' => '+255754123456',
            'org_email' => 'upendo@vicoba.co.tz',
            'default_interest_rate' => '10',
            'min_contribution' => '10000',
            'social_fund_amount' => '2000',
            'fine_late_contribution' => '500',
            'fine_missed_meeting' => '1000',
            'loan_max_multiple' => '3',
            'loan_min_payment_percent' => '10',
            'currency' => 'TSh',
            'meeting_frequency' => 'weekly',
            'enable_sms' => '0',
            'sms_provider' => 'africastalking',
            'enable_email' => '0',
            'lipa_namba' => '123456',
            'lipa_namba_provider' => 'mpesa',
        ];

        foreach ($settings as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        }
    }
}
