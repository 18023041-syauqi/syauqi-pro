<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained('habits')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');
            $table->enum('status', ['done', 'skipped', 'missed'])->default('done');
            $table->string('note', 300)->nullable();
            $table->integer('xp_earned')->default(0);
            $table->dateTime('logged_at')->useCurrent();

            $table->unique(['habit_id', 'log_date'], 'uq_habit_date');
            $table->index(['user_id', 'log_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habit_logs');
    }
};
