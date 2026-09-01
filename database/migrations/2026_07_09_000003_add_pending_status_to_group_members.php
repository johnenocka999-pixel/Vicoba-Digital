<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement("CREATE TABLE group_members_new (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, group_id INTEGER NOT NULL, role_id INTEGER, status VARCHAR(20) DEFAULT 'active' NOT NULL, joined_at DATETIME, created_at DATETIME, updated_at DATETIME, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE, FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL)");
            DB::statement("INSERT INTO group_members_new SELECT * FROM group_members");
            DB::statement("DROP TABLE group_members");
            DB::statement("ALTER TABLE group_members_new RENAME TO group_members");
            DB::statement("CREATE UNIQUE INDEX group_members_user_group_unique ON group_members(user_id, group_id)");
            return;
        }
        DB::statement("ALTER TABLE group_members MODIFY COLUMN status ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'active'");
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement("CREATE TABLE group_members_old (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL, group_id INTEGER NOT NULL, role_id INTEGER, status VARCHAR(20) DEFAULT 'active' NOT NULL, joined_at DATETIME, created_at DATETIME, updated_at DATETIME, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE, FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL)");
            DB::statement("INSERT INTO group_members_old SELECT * FROM group_members");
            DB::statement("DROP TABLE group_members");
            DB::statement("ALTER TABLE group_members_old RENAME TO group_members");
            DB::statement("CREATE UNIQUE INDEX group_members_user_group_unique ON group_members(user_id, group_id)");
            return;
        }
        DB::statement("ALTER TABLE group_members MODIFY COLUMN status ENUM('active', 'inactive', 'suspended') DEFAULT 'active'");
    }
};
