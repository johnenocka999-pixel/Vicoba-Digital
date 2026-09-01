<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('action_type');
            $table->index('model_type');
            $table->index('created_at');
        });
        Schema::table('transactions_ledger', function (Blueprint $table) {
            $table->index('group_id');
            $table->index('type');
            $table->index('direction');
            $table->index('created_at');
            $table->index('reference_type');
            $table->index('reference_id');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['action_type']);
            $table->dropIndex(['model_type']);
            $table->dropIndex(['created_at']);
        });
        Schema::table('transactions_ledger', function (Blueprint $table) {
            $table->dropIndex(['group_id']);
            $table->dropIndex(['type']);
            $table->dropIndex(['direction']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['reference_type']);
            $table->dropIndex(['reference_id']);
        });
    }
};
