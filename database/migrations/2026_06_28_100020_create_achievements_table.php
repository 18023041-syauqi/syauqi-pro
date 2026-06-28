<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('description', 300);
            $table->string('icon', 50);
            $table->string('color', 7)->nullable();
            $table->enum('condition_type', [
                'task_total', 'task_streak_days', 'task_early_count',
                'habit_streak', 'habit_total',
                'mood_checkin_total', 'mood_checkin_streak',
                'focus_session_total', 'focus_minutes_total',
                'brain_dump_total', 'weekly_review_total',
                'level_reached', 'xp_total',
                'routine_streak',
            ]);
            $table->integer('condition_value');
            $table->integer('xp_reward')->default(50);
            $table->boolean('is_secret')->default(false);
            $table->integer('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
