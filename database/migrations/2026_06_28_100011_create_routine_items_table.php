<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routine_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained('routines')->cascadeOnDelete();
            $table->unsignedBigInteger('task_template_id')->nullable();
            $table->string('title', 300);
            $table->text('description')->nullable();
            $table->integer('item_order')->default(0);
            $table->integer('estimated_minutes')->nullable();
            $table->boolean('is_optional')->default(false);
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('task_template_id')->references('id')->on('task_templates')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_items');
    }
};
