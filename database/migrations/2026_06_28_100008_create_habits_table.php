<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('color', 7)->nullable();

            // Schedule
            $table->enum('frequency_type', ['daily', 'weekly', 'custom'])->default('daily');
            $table->string('frequency_days', 20)->nullable();
            $table->time('target_time')->nullable();
            $table->integer('estimated_minutes')->nullable();

            // Stacking
            $table->unsignedBigInteger('after_habit_id')->nullable();
            $table->string('cue', 200)->nullable();
            $table->string('routine_note', 200)->nullable();
            $table->string('reward_note', 200)->nullable();

            // Reward
            $table->integer('xp_per_completion')->default(5);

            // Streak
            $table->integer('streak_current')->default(0);
            $table->integer('streak_longest')->default(0);
            $table->date('streak_updated_date')->nullable();

            // Stats
            $table->integer('total_completions')->default(0);
            $table->integer('total_skips')->default(0);

            $table->boolean('is_active')->default(true);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
            $table->foreign('after_habit_id')->references('id')->on('habits')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
