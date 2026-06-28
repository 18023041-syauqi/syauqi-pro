<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();

            // Telegram
            $table->string('telegram_chat_id', 100)->nullable();
            $table->string('telegram_bot_token', 255)->nullable();
            $table->boolean('telegram_enabled')->default(false);

            // Reminder behaviour
            $table->integer('reminder_buffer_minutes')->default(30);
            $table->integer('nag_interval_minutes')->default(60);
            $table->integer('nag_max_times')->default(3);

            // Mood check-in schedule
            $table->boolean('mood_check_enabled')->default(true);
            $table->decimal('mood_check_interval_hours', 4, 1)->default(3.0);
            $table->time('mood_check_start_time')->default('08:00:00');
            $table->time('mood_check_end_time')->default('22:00:00');

            // Focus
            $table->integer('focus_task_limit')->default(5);
            $table->integer('default_pomodoro_minutes')->default(25);
            $table->integer('default_break_minutes')->default(5);

            // Time blindness
            $table->boolean('time_blindness_enabled')->default(false);
            $table->integer('time_blindness_interval_min')->default(30);

            // Energy-based task recommendation
            $table->integer('low_energy_max_duration')->default(15);
            $table->integer('high_energy_min_duration')->default(30);

            // UI / UX
            $table->enum('theme', ['light', 'dark', 'auto'])->default('auto');
            $table->string('language', 10)->default('id');
            $table->boolean('show_xp_bar')->default(true);
            $table->enum('celebration_style', ['minimal', 'normal', 'extra'])->default('normal');

            // Weekly review
            $table->tinyInteger('weekly_review_day')->default(0);
            $table->time('weekly_review_time')->default('20:00:00');

            // Emergency mode trigger
            $table->integer('emergency_mood_threshold')->default(1);

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
