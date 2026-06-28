<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('triggered_at')->useCurrent();
            $table->enum('trigger_source', ['manual', 'mood_threshold', 'auto'])->default('manual');
            $table->unsignedBigInteger('mood_checkin_id')->nullable();
            $table->text('instruction')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->text('note')->nullable();

            $table->foreign('mood_checkin_id')->references('id')->on('mood_checkins')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_sessions');
    }
};
