<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Illuminate\Database\Seeder;
class UserNotificationPreferenceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        foreach ($users as $user) {
            UserNotificationPreference::firstOrCreate(
                ['user_id' => $user->id, 'notification_type' => '*'],
                ['email' => true, 'in_app' => true]
            );
        }
    }
}
