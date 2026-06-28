<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Global reference data
            LevelSeeder::class,
            AchievementSeeder::class,
            TaskTemplateSeeder::class,

            // Single user + their per-user data
            UserSeeder::class,
            CategorySeeder::class,
            EmergencyInstructionSeeder::class,
        ]);
    }
}
