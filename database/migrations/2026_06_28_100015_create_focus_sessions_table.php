<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('focus_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('task_id')->nullable();
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();
            $table->integer('planned_minutes')->default(25);
            $table->integer('actual_minutes')->nullable();
            $table->enum('timer_type', ['pomodoro', 'custom', 'open'])->default('pomodoro');
            $table->enum('status', ['active', 'completed', 'abandoned'])->default('active');
            $table->integer('interruptions')->default(0);
            $table->text('note')->nullable();
            $table->integer('xp_earned')->default(0);

            $table->foreign('task_id')->references('id')->on('tasks')->nullOnDelete();
            $table->index(['user_id', 'started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_sessions');
    }
};
