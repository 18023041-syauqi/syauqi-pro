<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained('achievements')->cascadeOnDelete();
            $table->dateTime('unlocked_at')->useCurrent();
            $table->integer('xp_granted');
            $table->boolean('notified')->default(false);

            $table->unique(['user_id', 'achievement_id'], 'uq_user_achievement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
    }
};
