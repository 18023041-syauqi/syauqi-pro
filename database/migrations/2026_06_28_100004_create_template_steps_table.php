<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('task_templates')->cascadeOnDelete();
            $table->unsignedBigInteger('parent_step_id')->nullable();
            $table->string('title', 300);
            $table->text('description')->nullable();
            $table->integer('step_order')->default(0);
            $table->integer('estimated_minutes')->nullable();
            $table->enum('complexity', ['low', 'medium', 'high'])->default('low');
            $table->enum('energy_required', ['low', 'medium', 'high'])->default('low');
            $table->boolean('is_optional')->default(false);
            $table->text('tip')->nullable();

            $table->foreign('parent_step_id')->references('id')->on('template_steps')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_steps');
    }
};
