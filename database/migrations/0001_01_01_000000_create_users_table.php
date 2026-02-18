<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('avatar')->default("data:image/png;base64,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");
            $table->text('profile')->nullable();
            $table->string('location')->nullable();
            $table->string('link')->nullable();
            $table->string('linkText')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
