<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->insert([
            'key' => 'enable_email',
            'value' => '1',
            'group' => 'notifications',
            'label' => 'Enable Email Notifications',
            'type' => 'boolean',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    public function down(): void
    {
        DB::table('settings')->where('key', 'enable_email')->delete();
    }
};
