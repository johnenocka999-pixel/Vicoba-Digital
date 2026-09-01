<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('description');
            $table->decimal('registration_fee', 12, 2)->default(100000)->after('social_fund_amount');
            $table->integer('max_members')->default(30)->after('registration_fee');
        });
    }

    public function down(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'registration_fee', 'max_members']);
        });
    }
};
