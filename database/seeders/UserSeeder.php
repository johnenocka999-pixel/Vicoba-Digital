<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $verifiedAt = Carbon::now()->subMonths(10);

        $chairperson = User::firstOrCreate(
            ['email' => 'rehema@gmail.com'],
            [
                'name' => 'Rehema Said',
                'phone' => '+255754123456',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => $verifiedAt,
                'sex' => 'female',
                'location' => 'Dar es Salaam',
            ]
        );
        $chairperson->roles()->syncWithoutDetaching(Role::where('name', 'chairperson')->first());

        $treasurer = User::firstOrCreate(
            ['email' => 'asha@gmail.com'],
            [
                'name' => 'Asha Juma',
                'phone' => '+255782654789',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => $verifiedAt,
                'sex' => 'female',
                'location' => 'Arusha',
            ]
        );
        $treasurer->roles()->syncWithoutDetaching(Role::where('name', 'treasurer')->first());

        $secretary = User::firstOrCreate(
            ['email' => 'juma@gmail.com'],
            [
                'name' => 'Juma Hassan',
                'phone' => '+255687321654',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => $verifiedAt,
                'sex' => 'male',
                'location' => 'Dodoma',
            ]
        );
        $secretary->roles()->syncWithoutDetaching(Role::where('name', 'secretary')->first());

        $memberRole = Role::where('name', 'member')->first();
        $members = [
            ['name' => 'Neema Hassan', 'email' => 'neema@gmail.com', 'phone' => '+255754987123', 'sex' => 'female', 'location' => 'Mwanza'],
            ['name' => 'Baraka John', 'email' => 'baraka@gmail.com', 'phone' => '+255782456789', 'sex' => 'male', 'location' => 'Tanga'],
            ['name' => 'Amina Rashid', 'email' => 'amina@gmail.com', 'phone' => '+255687123987', 'sex' => 'female', 'location' => 'Zanzibar'],
            ['name' => 'David Mwangi', 'email' => 'david@gmail.com', 'phone' => '+255754654321', 'sex' => 'male', 'location' => 'Morogoro'],
            ['name' => 'Grace Peter', 'email' => 'grace@gmail.com', 'phone' => '+255782987654', 'sex' => 'female', 'location' => 'Iringa'],
            ['name' => 'Hussein Ali', 'email' => 'hussein@gmail.com', 'phone' => '+255687321789', 'sex' => 'male', 'location' => 'Mbeya'],
            ['name' => 'Irene James', 'email' => 'irene@gmail.com', 'phone' => '+255754321456', 'sex' => 'female', 'location' => 'Dar es Salaam'],
            ['name' => 'Joseph Kimaro', 'email' => 'joseph@gmail.com', 'phone' => '+255782789123', 'sex' => 'male', 'location' => 'Kilimanjaro'],
            ['name' => 'Khadija Suleiman', 'email' => 'khadija@gmail.com', 'phone' => '+255687654987', 'sex' => 'female', 'location' => 'Tabora'],
            ['name' => 'Leah Thomas', 'email' => 'leah@gmail.com', 'phone' => '+255754123789', 'sex' => 'female', 'location' => 'Shinyanga'],
            ['name' => 'Musa Ibrahim', 'email' => 'musa@gmail.com', 'phone' => '+255782456123', 'sex' => 'male', 'location' => 'Kigoma'],
            ['name' => 'Naomi Charles', 'email' => 'naomi@gmail.com', 'phone' => '+255687987321', 'sex' => 'female', 'location' => 'Arusha'],
            ['name' => 'Oscar Lema', 'email' => 'oscar@gmail.com', 'phone' => '+255754654789', 'sex' => 'male', 'location' => 'Mwanza'],
            ['name' => 'Pendo John', 'email' => 'pendo@gmail.com', 'phone' => '+255782321456', 'sex' => 'female', 'location' => 'Dodoma'],
            ['name' => 'Salma Khamis', 'email' => 'salma@gmail.com', 'phone' => '+255687123654', 'sex' => 'female', 'location' => 'Lindi'],
            ['name' => 'Tumu Daniel', 'email' => 'tumu@gmail.com', 'phone' => '+255754987456', 'sex' => 'male', 'location' => 'Singida'],
            ['name' => 'Upendo Samwel', 'email' => 'upendo@gmail.com', 'phone' => '+255782654123', 'sex' => 'male', 'location' => 'Mara'],
            ['name' => 'Yusuph Ramadhan', 'email' => 'yusuph@gmail.com', 'phone' => '+255687456789', 'sex' => 'male', 'location' => 'Tanga'],
            ['name' => 'Zainabu Omar', 'email' => 'zainabu@gmail.com', 'phone' => '+255754789321', 'sex' => 'female', 'location' => 'Mtwara'],
            ['name' => 'Salum Abdallah', 'email' => 'salum@gmail.com', 'phone' => '+255782123789', 'sex' => 'male', 'location' => 'Dar es Salaam'],
        ];
        foreach ($members as $memberData) {
            $user = User::firstOrCreate(
                ['email' => $memberData['email']],
                array_merge($memberData, [
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => $verifiedAt->copy()->addDays(rand(0, 14)),
                ])
            );
            $user->roles()->syncWithoutDetaching($memberRole);
        }
    }
}
