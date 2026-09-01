<?php
namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Seeder;
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'chairperson', 'description' => 'Group chairperson - oversees operations and system administration'],
            ['name' => 'treasurer', 'description' => 'Group treasurer - manages financial transactions'],
            ['name' => 'secretary', 'description' => 'Group secretary - manages meetings and records'],
            ['name' => 'member', 'description' => 'Regular group member'],
        ];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
