<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('week_start');
            $table->date('week_end');

            // Tasks
            $table->integer('tasks_completed')->default(0);
            $table->integer('tasks_created')->default(0);
            $table->integer('tasks_overdue')->default(0);
            $table->decimal('tasks_completion_rate', 5, 2)->default(0);

            // Habits
            $table->integer('habits_done')->default(0);
            $table->integer('habits_missed')->default(0);
            $table->decimal('habits_completion_pct', 5, 2)->default(0);
            $table->integer('habit_best_streak')->default(0);

            // Focus
            $table->integer('focus_sessions_count')->default(0);
            $table->integer('focus_minutes_total')->default(0);

            // Mood
            $table->decimal('mood_avg_energy', 3, 1)->nullable();
            $table->integer('mood_checkin_count')->default(0);
            $table->string('most_common_mood', 50)->nullable();

            // XP
            $table->integer('xp_earned')->default(0);
            $table->integer('xp_prev_week')->default(0);
            $table->decimal('xp_delta_pct', 6, 2)->nullable();

            // Top performer
            $table->date('most_productive_day')->nullable();
            $table->decimal('most_productive_day_score', 5, 2)->nullable();
            $table->date('hardest_day')->nullable();
            $table->decimal('hardest_day_score', 5, 2)->nullable();
            $table->unsignedBigInteger('top_category_id')->nullable();
            $table->string('top_category_title', 100)->nullable();

            // Week score
            $table->decimal('week_score', 5, 2)->nullable();
            $table->tinyInteger('active_days')->default(0);

            $table->dateTime('generated_at')->useCurrent();

            $table->unique(['user_id', 'week_start']);
            $table->foreign('top_category_id')->references('id')->on('categories')->nullOnDelete();
            $table->index(['user_id', 'week_start'], 'idx_week_start');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_snapshots');
    }
};
