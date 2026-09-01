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
        DB::statement('ALTER TABLE `audit_logs` MODIFY COLUMN `action_type` VARCHAR(50) NOT NULL');
        DB::statement('ALTER TABLE `contributions` MODIFY COLUMN `type` VARCHAR(50) NOT NULL');
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }
        DB::statement('ALTER TABLE `audit_logs` MODIFY COLUMN `action_type` VARCHAR(50) NOT NULL');
        DB::statement('ALTER TABLE `contributions` MODIFY COLUMN `type` VARCHAR(50) NOT NULL');
    }
};
