<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_xp', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->integer('total_xp')->default(0);
            $table->integer('current_level')->default(1);
            $table->integer('xp_this_week')->default(0);
            $table->integer('xp_this_month')->default(0);
            $table->integer('xp_yesterday')->default(0);
            $table->integer('xp_last_week')->default(0);
            $table->integer('xp_last_month')->default(0);
            $table->date('last_active_date')->nullable();
            $table->date('week_reset_date')->nullable();
            $table->date('month_reset_date')->nullable();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_xp');
    }
};
