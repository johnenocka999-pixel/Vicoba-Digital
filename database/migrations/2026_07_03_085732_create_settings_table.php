<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('label')->nullable();
            $table->string('type')->default('text');
            $table->timestamps();
        });
        $defaults = [
            ['key' => 'org_name', 'value' => 'VICOBA Group', 'group' => 'general', 'label' => 'Organization Name', 'type' => 'text'],
            ['key' => 'org_address', 'value' => '', 'group' => 'general', 'label' => 'Organization Address', 'type' => 'text'],
            ['key' => 'org_phone', 'value' => '', 'group' => 'general', 'label' => 'Organization Phone', 'type' => 'text'],
            ['key' => 'org_email', 'value' => '', 'group' => 'general', 'label' => 'Organization Email', 'type' => 'text'],
            ['key' => 'default_interest_rate', 'value' => '10', 'group' => 'loans', 'label' => 'Default Interest Rate (%)', 'type' => 'number'],
            ['key' => 'min_contribution', 'value' => '2000', 'group' => 'contributions', 'label' => 'Minimum Contribution (TSh)', 'type' => 'number'],
            ['key' => 'social_fund_amount', 'value' => '1000', 'group' => 'contributions', 'label' => 'Social Fund Amount (TSh)', 'type' => 'number'],
            ['key' => 'fine_late_contribution', 'value' => '500', 'group' => 'fines', 'label' => 'Fine for Late Contribution (TSh)', 'type' => 'number'],
            ['key' => 'fine_missed_meeting', 'value' => '1000', 'group' => 'fines', 'label' => 'Fine for Missed Meeting (TSh)', 'type' => 'number'],
            ['key' => 'loan_max_multiple', 'value' => '3', 'group' => 'loans', 'label' => 'Loan Max Multiple of Savings', 'type' => 'number'],
            ['key' => 'loan_min_payment_percent', 'value' => '10', 'group' => 'loans', 'label' => 'Minimum Weekly Loan Payment (%)', 'type' => 'number'],
            ['key' => 'currency', 'value' => 'TSh', 'group' => 'general', 'label' => 'Currency Symbol', 'type' => 'text'],
            ['key' => 'meeting_frequency', 'value' => 'weekly', 'group' => 'meetings', 'label' => 'Meeting Frequency', 'type' => 'select'],
            ['key' => 'enable_sms', 'value' => '0', 'group' => 'notifications', 'label' => 'Enable SMS Notifications', 'type' => 'boolean'],
            ['key' => 'sms_provider', 'value' => 'africastalking', 'group' => 'notifications', 'label' => 'SMS Provider', 'type' => 'text'],
        ];
        foreach ($defaults as $s) {
            DB::table('settings')->insert($s + ['created_at' => now(), 'updated_at' => now()]);
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
