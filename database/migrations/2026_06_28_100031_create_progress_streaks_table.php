<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_streaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('streak_type', 100);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_title', 200)->nullable();

            $table->integer('current_streak')->default(0);
            $table->integer('longest_streak')->default(0);
            $table->date('last_active_date')->nullable();
            $table->date('streak_started_at')->nullable();
            $table->date('longest_started_at')->nullable();
            $table->date('longest_ended_at')->nullable();

            $table->integer('total_active_days')->default(0);
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['user_id', 'streak_type'], 'uq_user_streak_type');
            $table->index(['user_id'], 'idx_user_streaks');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_streaks');
    }
};
