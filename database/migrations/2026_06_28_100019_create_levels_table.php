<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->integer('level')->primary();
            $table->string('title', 100);
            $table->integer('xp_required');
            $table->string('reward_message', 300)->nullable();
            $table->string('badge_icon', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
