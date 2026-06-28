<?php

namespace Database\Seeders;

use App\Models\EmergencyInstruction;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Default emergency-mode instructions (one calm action at a time).
 * Mirrors the examples noted in adhd_assistant_schema.sql §21.
 */
class EmergencyInstructionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (! $user) {
            return;
        }

        $rows = [
            ['any',         'Tarik napas 4 detik, tahan 4 detik, buang 4 detik. Ulangi 3x.'],
            ['any',         'Minum air putih dulu. Satu gelas.'],
            ['overwhelmed', 'Tulis 1 hal yang paling mengganggu pikiran lo sekarang. Cuma satu.'],
            ['anxious',     'Sebutkan 5 benda yang lo lihat sekarang. Pelan-pelan.'],
            ['low_energy',  'Lo ga harus produktif sekarang. Duduk dulu 2 menit.'],
            ['any',         'Jalan ke luar ruangan selama 2 menit. Sistem lo nunggu pas lo balik.'],
            ['any',         'Pilih SATU langkah terkecil yang mungkin. Lakuin itu aja.'],
        ];

        foreach ($rows as $i => [$condition, $instruction]) {
            EmergencyInstruction::updateOrCreate(
                ['user_id' => $user->id, 'instruction' => $instruction],
                ['condition' => $condition, 'sort_order' => $i, 'is_active' => true],
            );
        }
    }
}
