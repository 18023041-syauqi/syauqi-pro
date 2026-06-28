<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profile', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();

            // Identity
            $table->string('full_name', 200)->nullable();
            $table->string('nickname', 50)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('occupation', 200)->nullable();
            $table->string('workplace', 200)->nullable();
            $table->enum('work_schedule', ['wfh', 'wfo', 'hybrid', 'freelance', 'student', 'other'])->nullable();

            // Condition
            $table->enum('adhd_type', ['inattentive', 'hyperactive', 'combined', 'unknown'])->default('unknown')->nullable();
            $table->date('diagnosis_date')->nullable();
            $table->boolean('is_medicated')->nullable();
            $table->time('medication_time')->nullable();
            $table->string('comorbidities', 500)->nullable();
            $table->string('therapist_schedule', 200)->nullable();

            // Personal preferences
            $table->time('wake_up_time')->nullable();
            $table->time('sleep_time')->nullable();
            $table->string('peak_hours', 100)->nullable();
            $table->string('low_hours', 100)->nullable();

            // Known triggers
            $table->text('known_triggers')->nullable();
            $table->text('known_strengths')->nullable();
            $table->text('coping_strategies')->nullable();

            // Emergency info
            $table->string('emergency_contact', 200)->nullable();
            $table->text('crisis_note')->nullable();

            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profile');
    }
};
