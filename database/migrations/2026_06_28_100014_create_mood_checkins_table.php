<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mood_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('checked_at')->useCurrent();
            $table->date('check_date');
            $table->enum('time_of_day', ['morning', 'midday', 'afternoon', 'evening', 'night']);

            // Energy & Mood
            $table->tinyInteger('energy_level');
            $table->decimal('energy_rolling_avg_7d', 3, 1)->nullable();
            // SET column — cross-DB fallback as string, converted to SET on MySQL below
            $table->string('mood_type');
            $table->tinyInteger('mood_intensity')->default(3);

            // Additional context
            $table->string('note', 500)->nullable();
            // SET column — cross-DB fallback as nullable string, converted to SET on MySQL below
            $table->string('physical_state')->nullable();
            $table->string('location', 100)->nullable();
            $table->string('triggered_by', 200)->nullable();

            // Derived
            $table->boolean('is_emergency')->default(false);

            $table->index(['user_id', 'check_date']);
            $table->index(['user_id', 'checked_at'], 'idx_checked_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE mood_checkins MODIFY mood_type SET('focused','anxious','tired','overwhelmed','motivated','flat','irritable','happy','sad','stressed') NOT NULL");
            DB::statement("ALTER TABLE mood_checkins MODIFY physical_state SET('headache','hungry','sleepy','restless','pain','good') NULL");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mood_checkins');
    }
};
