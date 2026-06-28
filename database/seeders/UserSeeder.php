<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserSettings;
use App\Models\UserXp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the single SyauqiPro user + their settings / xp / profile rows.
 * Credentials come from .env (ADMIN_USERNAME / ADMIN_PASSWORD).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['username' => env('ADMIN_USERNAME', 'syauqi')],
            [
                'password_hash' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'display_name'  => env('ADMIN_DISPLAY_NAME', 'Syauqi'),
                'timezone'      => config('app.timezone', 'Asia/Jakarta'),
            ],
        );

        UserSettings::updateOrCreate(['user_id' => $user->id], []);

        UserXp::updateOrCreate(
            ['user_id' => $user->id],
            ['total_xp' => 0, 'current_level' => 1],
        );

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name'     => env('ADMIN_DISPLAY_NAME', 'Syauqi'),
                'nickname'      => 'Syauqi',
                'work_schedule' => 'hybrid',
                'adhd_type'     => 'combined',
            ],
        );
    }
}
