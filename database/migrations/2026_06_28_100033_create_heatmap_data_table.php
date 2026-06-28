<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('heatmap_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('activity_date');

            // Raw counts
            $table->integer('tasks_done')->default(0);
            $table->integer('habits_done')->default(0);
            $table->integer('focus_minutes')->default(0);
            $table->integer('mood_checkins')->default(0);
            $table->integer('xp_earned')->default(0);

            // Intensity score 0-4
            $table->tinyInteger('intensity')->default(0);

            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['user_id', 'activity_date']);
            $table->index(['user_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heatmap_data');
    }
};
