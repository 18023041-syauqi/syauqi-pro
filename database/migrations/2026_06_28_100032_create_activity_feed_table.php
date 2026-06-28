<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_feed', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('event_at')->useCurrent();
            $table->date('event_date');

            $table->enum('event_type', [
                'task_complete',
                'task_created',
                'task_overdue',
                'habit_done',
                'habit_streak_milestone',
                'routine_complete',
                'focus_start',
                'focus_complete',
                'mood_checkin',
                'brain_dump_created',
                'brain_dump_processed',
                'weekly_review_done',
                'level_up',
                'achievement_unlocked',
                'emergency_triggered',
                'emergency_resolved',
                'streak_milestone',
                'xp_milestone',
            ]);

            $table->string('entity_type', 50)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_title', 500)->nullable();

            // Display detail
            $table->string('summary', 300)->nullable();
            $table->integer('xp_earned')->default(0);
            $table->integer('streak_count')->nullable();

            // Flag
            $table->boolean('is_highlight')->default(false);
            $table->json('meta')->nullable();

            $table->index(['user_id', 'event_at'], 'idx_user_event_at');
            $table->index(['user_id', 'event_date'], 'idx_user_event_date');
            $table->index(['user_id', 'is_highlight'], 'idx_user_highlights');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_feed');
    }
};
