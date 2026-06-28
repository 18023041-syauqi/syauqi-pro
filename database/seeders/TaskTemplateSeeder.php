<?php

namespace Database\Seeders;

use App\Models\TaskTemplate;
use App\Models\TemplateStep;
use Illuminate\Database\Seeder;

/**
 * 13 system task-breakdown templates (matches adhd_assistant_schema.sql §7)
 * plus step-by-step breakdowns with ADHD-specific tips, so they're usable
 * the moment template-apply lands in Phase 4.
 */
class TaskTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->templates() as $t) {
            $template = TaskTemplate::updateOrCreate(
                ['name' => $t['name'], 'is_system' => true],
                [
                    'complexity'              => $t['complexity'],
                    'energy_required'         => $t['energy'],
                    'estimated_total_minutes' => $t['est'],
                    'icon'                    => $t['icon'],
                    'user_id'                 => null,
                ],
            );

            // Rebuild steps idempotently.
            TemplateStep::where('template_id', $template->id)->delete();
            foreach ($t['steps'] as $order => $step) {
                TemplateStep::create([
                    'template_id'       => $template->id,
                    'title'             => $step[0],
                    'estimated_minutes' => $step[1],
                    'tip'               => $step[2] ?? null,
                    'step_order'        => $order,
                    'complexity'        => 'low',
                    'energy_required'   => 'low',
                ]);
            }
        }
    }

    private function templates(): array
    {
        return [
            ['name' => 'Mandi', 'complexity' => 'low', 'energy' => 'low', 'est' => 15, 'icon' => 'ti-droplet', 'steps' => [
                ['Ambil handuk + baju ganti', 2, 'Siapin dulu biar ga keluar-masuk kamar mandi.'],
                ['Masuk, basahin badan', 3],
                ['Sabunan + keramas', 5],
                ['Bilas + keringin', 3],
                ['Pakai baju', 2],
            ]],
            ['name' => 'Mandi + Skincare', 'complexity' => 'medium', 'energy' => 'low', 'est' => 25, 'icon' => 'ti-droplet', 'steps' => [
                ['Siapin handuk, baju, skincare', 3, 'Taruh skincare di tempat yang keliatan.'],
                ['Mandi seperti biasa', 12],
                ['Cuci muka + toner', 4],
                ['Serum + moisturizer', 4],
                ['Sunscreen (kalau pagi)', 2, 'Non-negotiable kalau mau keluar.'],
            ]],
            ['name' => 'OTW Kantor', 'complexity' => 'medium', 'energy' => 'medium', 'est' => 60, 'icon' => 'ti-car', 'steps' => [
                ['Cek dompet, HP, kunci, kartu', 3, 'Selalu di urutan yang sama biar jadi muscle memory.'],
                ['Siapin tas + barang kerja', 5],
                ['Pakai sepatu + jaket', 3],
                ['Cek rute / transport', 2],
                ['Berangkat', 45],
            ]],
            ['name' => 'Masak Sederhana', 'complexity' => 'medium', 'energy' => 'medium', 'est' => 30, 'icon' => 'ti-soup', 'steps' => [
                ['Tentuin menu (jangan kelamaan)', 2, 'Default ke menu yang lo hafal. Decision fatigue itu nyata.'],
                ['Siapin bahan', 5],
                ['Potong / persiapan', 8],
                ['Masak', 12],
                ['Plating + cuci alat sebagian', 3, 'Cuci sambil masak biar ga numpuk.'],
            ]],
            ['name' => 'Rapiin Kamar', 'complexity' => 'high', 'energy' => 'high', 'est' => 45, 'icon' => 'ti-home', 'steps' => [
                ['Set timer 5 menit, mulai dari 1 sudut', 5, 'Jangan lihat keseluruhan. Satu sudut dulu.'],
                ['Kumpulin baju kotor', 7],
                ['Beresin meja / permukaan', 10],
                ['Buang sampah', 5],
                ['Rapiin tempat tidur', 5],
                ['Sapu / vacuum', 10],
                ['Lihat hasilnya, akui kerja lo', 3, 'Environment rapi = otak lebih bisa fokus.'],
            ]],
            ['name' => 'Bangun Pagi Minimal', 'complexity' => 'low', 'energy' => 'low', 'est' => 20, 'icon' => 'ti-sunrise', 'steps' => [
                ['Duduk dulu di kasur 1 menit', 1, 'Ga harus langsung gas. Duduk aja dulu.'],
                ['Minum air yang udah disiapin semalam', 2, 'Taruh botol di samping kasur dari semalam.'],
                ['Cuci muka', 3],
                ['Buka tirai / cahaya masuk', 1, 'Cahaya pagi reset jam biologis lo.'],
                ['Pindah ke ruangan lain', 2],
            ]],
            ['name' => 'Morning Routine Lengkap', 'complexity' => 'high', 'energy' => 'medium', 'est' => 90, 'icon' => 'ti-sunrise', 'steps' => [
                ['Bangun + minum air', 3],
                ['Mandi + skincare', 25],
                ['Sholat / mindful moment', 10],
                ['Sarapan', 20],
                ['Daily planning 5 menit', 5, '5 menit planning hemat 1 jam kebingungan.'],
                ['Mood check-in', 2],
                ['Siapin barang kerja', 10],
                ['Mulai task pertama', 15],
            ]],
            ['name' => 'Night Routine', 'complexity' => 'medium', 'energy' => 'low', 'est' => 30, 'icon' => 'ti-moon', 'steps' => [
                ['Brain dump sebelum tidur', 5, 'Kosongkan kepala biar tidur lebih nyenyak.'],
                ['Siapin baju + air buat besok', 4],
                ['Skincare malam', 5],
                ['Sikat gigi + cuci muka', 5],
                ['Jauhin layar', 1, 'Layar 30 menit sebelum tidur ganggu kualitas tidur.'],
                ['Set alarm', 1],
            ]],
            ['name' => 'Belanja Groceries', 'complexity' => 'medium', 'energy' => 'medium', 'est' => 60, 'icon' => 'ti-shopping-cart', 'steps' => [
                ['Tulis daftar belanja', 5, 'Belanja tanpa list = lupa + overspend.'],
                ['Cek yang udah ada di rumah', 3],
                ['Berangkat', 15],
                ['Belanja sesuai list', 25],
                ['Bayar + pulang', 12],
            ]],
            ['name' => 'Persiapan Meeting', 'complexity' => 'medium', 'energy' => 'medium', 'est' => 20, 'icon' => 'ti-users', 'steps' => [
                ['Baca agenda / tujuan meeting', 5],
                ['Siapin poin yang mau disampaikan', 7],
                ['Cek dokumen / link', 3],
                ['Tes audio / koneksi', 3],
                ['Siapin air + notes', 2],
            ]],
            ['name' => 'Setup WFH', 'complexity' => 'low', 'energy' => 'low', 'est' => 10, 'icon' => 'ti-device-laptop', 'steps' => [
                ['Buka laptop + charger', 2],
                ['Siapin air minum', 1],
                ['Tutup tab / app yang ganggu', 2, 'Context switching makan 20-40% produktivitas.'],
                ['Buka task hari ini', 2],
                ['Set 1 fokus pertama', 3],
            ]],
            ['name' => 'Olahraga Ringan', 'complexity' => 'low', 'energy' => 'medium', 'est' => 20, 'icon' => 'ti-run', 'steps' => [
                ['Ganti baju olahraga', 3, 'Pakai baju olahraga = setengah jalan.'],
                ['Pemanasan', 4],
                ['Gerakan inti (jalan / stretching / bodyweight)', 10, 'Movement = dopamine. Natural ADHD hack.'],
                ['Pendinginan + minum', 3],
            ]],
            ['name' => 'Sesi Gym', 'complexity' => 'high', 'energy' => 'high', 'est' => 90, 'icon' => 'ti-barbell', 'steps' => [
                ['Siapin tas gym (baju, botol, handuk)', 5],
                ['Berangkat', 15],
                ['Pemanasan', 10],
                ['Latihan inti', 45],
                ['Pendinginan + stretching', 5],
                ['Pulang', 10],
            ]],
        ];
    }
}
