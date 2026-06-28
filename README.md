# SyauqiPro — Personal ADHD Assistant

> *"Jiyuu dimulai dari sini."*

Sistem operasi personal untuk satu user (Syauqi) — bukan to-do list, tapi second brain
yang dirancang mengurangi cognitive load. Dibangun mengikuti `software-planning.md`,
`design-brief.md`, `adhd_assistant_schema.sql`, dan `syauqipro_content_v2.md`.

## Tech stack

- **Laravel 11** (PHP 8.2+), Blade + **Alpine.js**, **Tailwind CSS (CDN)**, Chart.js, Tabler Icons
- **MySQL 8.0** (34 tabel), Queue & Scheduler via DB driver (shared-hosting friendly, no Redis)
- Notifikasi: **Telegram Bot API** (primer) + Browser Notification (fallback)
- Target hosting: **Rumahweb** shared hosting

## Design system

Semua token visual hidup di `public/css/syauqi.css` (`:root` CSS variables) — satu sumber
kebenaran. Tailwind (CDN) dipetakan ke variable tsb di `layouts/app.blade.php`, jadi **tidak
ada warna hardcoded** di luar variable. Karakter mentor **VALE** ada di `public/images/vale/`
(komponen `<x-vale-avatar>`). Semua copy app diambil dari `app/Data/AppContent.php` via helper
`app_content('key.path')` (rotasi harian).

## Setup lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_* (atau pakai DB_CONNECTION=sqlite untuk coba cepat) + ADMIN_USERNAME/ADMIN_PASSWORD
php artisan migrate --seed
php artisan serve
```

Login pakai `ADMIN_USERNAME` / `ADMIN_PASSWORD` dari `.env`.

## Deploy ke Rumahweb (ringkas)

1. Set PHP 8.2 di cPanel, buat database MySQL, isi `.env` (`DB_*`, `TELEGRAM_*`, `APP_URL`, `APP_DEBUG=false`).
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --seed --force`
4. Arahkan document root ke `public/`.
5. (Phase 2+) Tambah cron cPanel tiap menit: `php /path/artisan schedule:run`.

## Build progress

Mengikuti 7-phase build order di `software-planning.md`:

- [x] **Phase 1 — Foundation**: 34 migrasi, seeders (12 level "Gabungan", 14 achievement,
  13 template + steps, kategori, emergency instructions, user), auth single-user
  (username + `password_hash`), layout + design system + VALE, dashboard minimal,
  Task CRUD + mark complete, quick capture (AJAX). **→ Bisa nulis task & centang selesai.**
- [ ] Phase 2 — Reminder Engine (Telegram, nag, mood check-in)
- [ ] Phase 3 — Focus & Energy (Ngapain sekarang, focus timer, emergency mode)
- [ ] Phase 4 — Habits & Routines
- [ ] Phase 5 — XP & Rewards
- [ ] Phase 6 — Progress Tracker
- [ ] Phase 7 — Weekly Review & Polish

## Catatan keputusan

- **Sistem level**: 12 level (nama engineering dari `content_v2.md`: Calon Engineer → Founder)
  dengan `reward_message` bergaya VALE — keputusan "Gabungan". Lihat `LevelSeeder`.
- **ID**: semua PK/FK pakai `BIGINT UNSIGNED` (konvensi Laravel) demi konsistensi tipe FK,
  bukan `INT UNSIGNED` seperti di SQL mentah.
- **Kolom SET** (`mood_checkins.mood_type`, `physical_state`): SET asli di MySQL (via guarded
  `ALTER`), fallback `string` di SQLite untuk testing.
- Auth pakai `username` + `password_hash` (override `User::getAuthPassword()`), no email.
