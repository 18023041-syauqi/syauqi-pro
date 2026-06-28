<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('week_start');
            $table->date('week_end');

            // Auto-calculated stats
            $table->integer('tasks_completed')->default(0);
            $table->integer('tasks_created')->default(0);
            $table->integer('tasks_overdue')->default(0);
            $table->integer('habits_done')->default(0);
            $table->integer('habits_missed')->default(0);
            $table->decimal('mood_avg_energy', 3, 1)->nullable();
            $table->integer('mood_checkin_count')->default(0);
            $table->integer('focus_minutes_total')->default(0);
            $table->integer('xp_earned_this_week')->default(0);
            $table->date('best_day')->nullable();
            $table->date('hardest_day')->nullable();

            // Reflection answers
            $table->text('reflection_q1')->nullable();
            $table->text('reflection_a1')->nullable();
            $table->text('reflection_q2')->nullable();
            $table->text('reflection_a2')->nullable();
            $table->text('reflection_q3')->nullable();
            $table->text('reflection_a3')->nullable();

            // Delivery
            $table->boolean('sent_via_telegram')->default(false);
            $table->dateTime('sent_at')->nullable();

            $table->enum('status', ['draft', 'completed'])->default('draft');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('completed_at')->nullable();

            $table->unique(['user_id', 'week_start'], 'uq_user_week');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_reviews');
    }
};
