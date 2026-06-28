<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SyauqiPro — users table.
 *
 * Single-user app: login is by username + password_hash (no email).
 * Mirrors the `users` table from adhd_assistant_schema.sql but uses
 * BIGINT UNSIGNED ids (Laravel convention) so every domain FK lines up.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password_hash');
            $table->string('display_name', 100)->nullable();
            $table->string('avatar_url', 500)->nullable();
            $table->string('timezone', 100)->default('Asia/Jakarta');
            $table->rememberToken();
            $table->timestamps();
        });

        // Kept for shared-hosting friendliness even though SESSION_DRIVER=file
        // by default — lets the user switch to the database driver with no migration.
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};
