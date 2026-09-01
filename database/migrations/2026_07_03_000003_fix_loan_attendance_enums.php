<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }
        DB::statement("ALTER TABLE `loans` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'pending'");
        DB::statement('ALTER TABLE `attendance` MODIFY COLUMN `status` VARCHAR(50) NOT NULL');
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }
        DB::statement("ALTER TABLE `loans` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'pending'");
        DB::statement('ALTER TABLE `attendance` MODIFY COLUMN `status` VARCHAR(50) NOT NULL');
    }
};
