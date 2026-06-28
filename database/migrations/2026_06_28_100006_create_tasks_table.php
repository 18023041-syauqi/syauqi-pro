<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('parent_task_id')->nullable();
            $table->unsignedBigInteger('template_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();

            // Content
            $table->string('title', 500);
            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            // Status & Priority
            $table->enum('status', ['inbox', 'today', 'in_progress', 'done', 'cancelled', 'archived'])->default('inbox');
            $table->enum('priority', ['must-today', 'if-can', 'someday', 'waiting'])->default('if-can');
            $table->enum('urgency', ['urgent', 'not-urgent'])->default('not-urgent');
            $table->enum('importance', ['important', 'not-important'])->default('not-important');

            // Time
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();
            $table->date('start_date')->nullable();
            $table->integer('estimated_minutes')->nullable();
            $table->integer('actual_minutes')->nullable();

            // Energy & complexity
            $table->enum('energy_required', ['low', 'medium', 'high'])->default('medium');
            $table->enum('complexity', ['low', 'medium', 'high'])->default('medium');

            // Recurrence
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurrence_type', ['daily', 'weekly', 'monthly', 'custom'])->nullable();
            $table->string('recurrence_days', 20)->nullable();
            $table->date('recurrence_end_date')->nullable();

            // Context
            $table->string('context_location', 100)->nullable();
            $table->string('context_tool', 100)->nullable();

            // Reward
            $table->integer('xp_reward')->default(10);
            $table->integer('bonus_xp_early')->default(15);

            // Flags
            $table->boolean('is_quick_win')->default(false);
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_private')->default(false);

            // Timestamps
            $table->dateTime('completed_at')->nullable();
            $table->date('completed_date')->nullable();
            $table->dateTime('snoozed_until')->nullable();
            $table->timestamps();

            $table->foreign('parent_task_id')->references('id')->on('tasks')->nullOnDelete();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();

            $table->index(['user_id', 'status'], 'idx_user_status');
            $table->index(['user_id', 'due_date'], 'idx_user_due');
            $table->index(['user_id', 'priority'], 'idx_user_priority');
            $table->index(['user_id', 'completed_date'], 'idx_completed_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
