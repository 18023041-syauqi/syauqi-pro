<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

/**
 * 12-level progression — "Gabungan" decision:
 * engineering/leadership names + XP thresholds from syauqipro_content_v2.md,
 * with reward_message rewritten in VALE's voice (terse mentor).
 */
class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [1,  'Calon Engineer',     0,     'Awal dari segalanya. Pilih satu hal, lalu mulai.',          'ti-seedling'],
            [2,  'Trainee',            151,   'Lo mulai belajar sistemnya. Itu yang paling susah.',        'ti-shoe'],
            [3,  'Junior Analyst',     351,   'Pattern mulai terbentuk. Jaga ritmenya.',                   'ti-repeat'],
            [4,  'Analyst',            701,   'Lo udah punya ritme. Sekarang jaga momentum.',              'ti-rocket'],
            [5,  'Senior Analyst',     1201,  'Konsistensi lo mulai keliatan. Dari sini naik lebih cepat.','ti-target'],
            [6,  'Consultant',         2001,  'Lo tau cara kerja sistem lo sendiri. Itu kekuatan.',        'ti-shield'],
            [7,  'Senior Consultant',  3001,  'Orang-orang mulai notice. Tapi ini belum finish line.',     'ti-wave-sine'],
            [8,  'Manager',            4501,  'Lo udah bisa manage diri lo. That is the hardest leadership.','ti-chart-arrows-vertical'],
            [9,  'Director',           6501,  'Visi lo makin jelas. Eksekusi nyusul.',                     'ti-calendar-check'],
            [10, 'VP',                 9001,  'Lo operate di level berbeda. Pertahankan.',                 'ti-star'],
            [11, 'C-Suite',            12001, 'Eksekusi lo world class. Bukan kebetulan — ini sistem.',    'ti-crown'],
            [12, 'Founder',            16001, 'Lo udah bangun sistem yang works for you. Sekarang yang sebenarnya dimulai.', 'ti-trophy'],
        ];

        foreach ($levels as [$level, $title, $xp, $msg, $icon]) {
            Level::updateOrCreate(
                ['level' => $level],
                ['title' => $title, 'xp_required' => $xp, 'reward_message' => $msg, 'badge_icon' => $icon],
            );
        }
    }
}
