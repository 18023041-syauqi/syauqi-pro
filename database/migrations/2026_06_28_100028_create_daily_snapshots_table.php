<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('snapshot_date');

            // Tasks
            $table->integer('tasks_completed')->default(0);
            $table->integer('tasks_created')->default(0);
            $table->integer('tasks_overdue')->default(0);
            $table->integer('tasks_cancelled')->default(0);
            $table->integer('tasks_snoozed')->default(0);
            $table->integer('tasks_must_today_done')->default(0);
            $table->integer('tasks_must_today_total')->default(0);
            $table->unsignedBigInteger('best_focus_task_id')->nullable();
            $table->string('best_focus_task_title', 500)->nullable();

            // Habits
            $table->integer('habits_done')->default(0);
            $table->integer('habits_missed')->default(0);
            $table->integer('habits_skipped')->default(0);
            $table->integer('habits_total_active')->default(0);
            $table->decimal('habits_completion_pct', 5, 2)->default(0);

            // Routines
            $table->integer('routines_completed')->default(0);
            $table->integer('routines_total')->default(0);
            $table->decimal('routine_avg_completion_pct', 5, 2)->default(0);

            // Focus
            $table->integer('focus_sessions_count')->default(0);
            $table->integer('focus_minutes_total')->default(0);
            $table->integer('focus_interruptions_total')->default(0);

            // Mood & Energy
            $table->integer('mood_checkin_count')->default(0);
            $table->decimal('mood_avg_energy', 3, 1)->nullable();
            $table->tinyInteger('mood_min_energy')->nullable();
            $table->tinyInteger('mood_max_energy')->nullable();
            $table->string('most_common_mood', 50)->nullable();

            // XP & Rewards
            $table->integer('xp_earned')->default(0);
            $table->integer('achievements_unlocked')->default(0);

            // Brain Dumps
            $table->integer('brain_dumps_created')->default(0);
            $table->integer('brain_dumps_processed')->default(0);

            // Streaks
            $table->integer('task_streak_at_day')->default(0);
            $table->integer('mood_checkin_streak_at_day')->default(0);

            // Derived score
            $table->decimal('day_score', 5, 2)->nullable();

            // Flag
            $table->boolean('is_rest_day')->default(false);
            $table->string('note', 500)->nullable();
            $table->dateTime('generated_at')->useCurrent();

            $table->unique(['user_id', 'snapshot_date'], 'uq_user_date');
            $table->index(['user_id', 'snapshot_date'], 'idx_snapshot_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_snapshots');
    }
};
