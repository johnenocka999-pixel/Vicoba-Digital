<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->insert([
            'key' => 'lipa_namba',
            'value' => '123456',
            'group' => 'payment',
            'label' => 'Lipa Namba (Payment Number)',
            'type' => 'text',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('settings')->insert([
            'key' => 'lipa_namba_provider',
            'value' => 'Tigo Pesa',
            'group' => 'payment',
            'label' => 'Mobile Money Provider',
            'type' => 'text',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['lipa_namba', 'lipa_namba_provider'])->delete();
    }
};
