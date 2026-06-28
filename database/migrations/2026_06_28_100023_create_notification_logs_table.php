<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 50);
            $table->enum('channel', ['telegram', 'browser']);
            $table->text('message');
            $table->enum('status', ['sent', 'failed']);
            $table->string('error_msg', 500)->nullable();
            $table->dateTime('sent_at')->useCurrent();

            $table->index(['user_id', 'sent_at'], 'idx_user_sent');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
