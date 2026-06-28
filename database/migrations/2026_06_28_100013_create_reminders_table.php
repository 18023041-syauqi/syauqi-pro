<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Source (one of these)
            $table->unsignedBigInteger('task_id')->nullable();
            $table->unsignedBigInteger('habit_id')->nullable();
            $table->unsignedBigInteger('routine_id')->nullable();

            $table->enum('type', ['due', 'buffer', 'nag', 'mood_check', 'time_blindness', 'custom']);
            $table->text('message')->nullable();
            $table->dateTime('scheduled_at');
            $table->dateTime('sent_at')->nullable();
            $table->enum('channel', ['telegram', 'browser', 'both'])->default('telegram');
            $table->enum('status', ['pending', 'sent', 'failed', 'cancelled'])->default('pending');
            $table->integer('nag_count')->default(0);
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('task_id')->references('id')->on('tasks')->cascadeOnDelete();
            $table->foreign('habit_id')->references('id')->on('habits')->cascadeOnDelete();
            $table->foreign('routine_id')->references('id')->on('routines')->cascadeOnDelete();

            $table->index(['scheduled_at', 'status'], 'idx_scheduled');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
