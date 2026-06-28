<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('year');
            $table->tinyInteger('month');
            $table->date('month_start');
            $table->date('month_end');

            // Tasks
            $table->integer('tasks_completed')->default(0);
            $table->integer('tasks_created')->default(0);
            $table->integer('tasks_overdue')->default(0);
            $table->decimal('avg_daily_tasks_completed', 5, 2)->default(0);

            // Habits
            $table->json('habits_summary')->nullable();
            $table->decimal('habits_avg_completion_pct', 5, 2)->default(0);
            $table->integer('longest_habit_streak')->default(0);
            $table->unsignedBigInteger('best_habit_id')->nullable();
            $table->string('best_habit_title', 200)->nullable();

            // Focus
            $table->integer('focus_minutes_total')->default(0);
            $table->integer('focus_sessions_count')->default(0);
            $table->decimal('avg_daily_focus_minutes', 6, 2)->default(0);

            // Mood
            $table->decimal('mood_avg_energy', 3, 1)->nullable();
            $table->enum('mood_trend', ['improving', 'stable', 'declining', 'fluctuating'])->nullable();
            $table->integer('mood_checkin_total')->default(0);

            // XP
            $table->integer('xp_earned')->default(0);
            $table->integer('xp_prev_month')->default(0);
            $table->decimal('xp_delta_pct', 6, 2)->nullable();
            $table->integer('achievements_unlocked')->default(0);

            // Streaks
            $table->integer('longest_task_streak')->default(0);
            $table->date('longest_task_streak_start')->nullable();
            $table->date('longest_task_streak_end')->nullable();

            // Best / hardest
            $table->date('best_week_start')->nullable();
            $table->decimal('best_week_score', 5, 2)->nullable();
            $table->date('hardest_week_start')->nullable();
            $table->decimal('hardest_week_score', 5, 2)->nullable();
            $table->unsignedBigInteger('top_category_id')->nullable();
            $table->string('top_category_title', 100)->nullable();

            // Month score
            $table->decimal('month_score', 5, 2)->nullable();
            $table->tinyInteger('active_days')->default(0);

            $table->dateTime('generated_at')->useCurrent();

            $table->unique(['user_id', 'year', 'month'], 'uq_user_month');
            $table->foreign('top_category_id')->references('id')->on('categories')->nullOnDelete();
            $table->index(['user_id', 'year', 'month'], 'idx_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_snapshots');
    }
};
