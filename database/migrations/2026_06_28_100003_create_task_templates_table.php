<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->enum('complexity', ['low', 'medium', 'high'])->default('medium');
            $table->enum('energy_required', ['low', 'medium', 'high'])->default('medium');
            $table->integer('estimated_total_minutes')->nullable();
            $table->string('icon', 50)->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_public')->default(false);
            $table->integer('use_count')->default(0);
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_templates');
    }
};
