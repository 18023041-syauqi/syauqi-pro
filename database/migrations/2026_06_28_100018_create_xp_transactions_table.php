<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('source_type', [
                'task_complete', 'task_early', 'task_streak',
                'habit_complete', 'habit_streak_3', 'habit_streak_7', 'habit_streak_30',
                'mood_checkin', 'brain_dump_processed',
                'weekly_review', 'focus_session',
                'routine_complete', 'level_up_bonus',
                'manual',
            ]);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->integer('xp_earned');
            $table->string('bonus_reason', 200)->nullable();
            $table->integer('level_before')->nullable();
            $table->integer('level_after')->nullable();
            $table->dateTime('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_transactions');
    }
};
