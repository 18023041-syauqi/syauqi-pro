<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brain_dumps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->enum('dump_type', ['thought', 'worry', 'idea', 'task', 'mixed'])->default('mixed');
            $table->tinyInteger('energy_level')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->dateTime('processed_at')->nullable();
            $table->text('processing_note')->nullable();
            $table->dateTime('created_at')->useCurrent();

            $table->index(['user_id', 'is_processed'], 'idx_user_processed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brain_dumps');
    }
};
