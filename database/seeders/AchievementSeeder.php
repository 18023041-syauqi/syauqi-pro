<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

/**
 * 14 achievements — mirrors the seed block in adhd_assistant_schema.sql.
 */
class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Langkah Pertama', 'Selesaikan task pertama lo.',                         'ti-footprint',   '#4B9E8E', 'task_total',          1,   25],
            ['Rajin Banget',    'Selesaikan 10 task.',                                 'ti-check',       '#4B72C8', 'task_total',          10,  50],
            ['Task Monster',    'Selesaikan 100 task.',                                'ti-trophy',      '#C9A84C', 'task_total',          100, 200],
            ['Tepat Waktu',     'Selesaikan 5 task sebelum deadline.',                 'ti-clock-check', '#6B92E8', 'task_early_count',    5,   75],
            ['Streak 3 Hari',   'Selesaikan setidaknya 1 task 3 hari berturut-turut.', 'ti-flame',       '#FF6B6B', 'task_streak_days',    3,   50],
            ['Streak 7 Hari',   'Aktif 7 hari berturut-turut.',                        'ti-flame',       '#C84B4B', 'task_streak_days',    7,   150],
            ['Kenal Diri',      'Check-in mood 7 hari berturut-turut.',                'ti-heart',       '#6BBFB0', 'mood_checkin_streak', 7,   100],
            ['Fokus Pemula',    'Selesaikan 5 focus session.',                         'ti-brain',       '#4B72C8', 'focus_session_total', 5,   75],
            ['Jam Fokus',       'Akumulasi 60 menit focus session.',                   'ti-clock',       '#4B9E8E', 'focus_minutes_total', 60,  100],
            ['Habit Terbentuk', 'Streak habit 7 hari.',                                'ti-repeat',      '#6BBFB0', 'habit_streak',        7,   150],
            ['Habit Kuat',      'Streak habit 21 hari.',                               'ti-medal',       '#C9A84C', 'habit_streak',        21,  300],
            ['Refleksi',        'Selesaikan 4 weekly review.',                         'ti-notes',       '#8888A8', 'weekly_review_total', 4,   200],
            ['Level 5',         'Capai level 5.',                                      'ti-star',        '#C9A84C', 'level_reached',       5,   100],
            ['Founder',         'Capai level 12.',                                     'ti-award',       '#E8C96A', 'level_reached',       12,  500],
        ];

        foreach ($rows as $i => [$title, $desc, $icon, $color, $type, $value, $xp]) {
            Achievement::updateOrCreate(
                ['title' => $title],
                [
                    'description'     => $desc,
                    'icon'            => $icon,
                    'color'           => $color,
                    'condition_type'  => $type,
                    'condition_value' => $value,
                    'xp_reward'       => $xp,
                    'sort_order'      => $i,
                ],
            );
        }
    }
}
