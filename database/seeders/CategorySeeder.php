<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Default categories reflecting Syauqi's 4 roles + personal life.
 * Colours use the SyauqiPro palette hexes (data, not CSS).
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (! $user) {
            return;
        }

        $categories = [
            ['Net Zero',        'ti-leaf',      '#4B9E8E', 'work'],
            ['Consultant',      'ti-briefcase', '#4B72C8', 'work'],
            ['Kuliah',          'ti-school',    '#C9A84C', 'other'],
            ['Kabid Mamet KAT', 'ti-users',     '#C84B4B', 'social'],
            ['Pribadi',         'ti-user',      '#8888A8', 'personal'],
            ['Kesehatan',       'ti-heartbeat', '#6BBFB0', 'health'],
            ['Finansial',       'ti-wallet',    '#E8C96A', 'finance'],
        ];

        foreach ($categories as $i => [$name, $icon, $color, $type]) {
            Category::updateOrCreate(
                ['user_id' => $user->id, 'name' => $name],
                ['icon' => $icon, 'color' => $color, 'type' => $type, 'is_default' => true, 'sort_order' => $i],
            );
        }
    }
}
