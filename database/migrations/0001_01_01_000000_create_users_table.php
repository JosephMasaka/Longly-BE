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

            // Basic Info
            $table->string('name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable(); // nullable for social login users

            // Profile
            $table->string('avatar')->nullable();

            // OAuth Providers (store provider IDs)
            $table->string('google_id')->nullable()->unique();
            $table->string('facebook_id')->nullable()->unique();
            $table->string('x_id')->nullable()->unique(); // Twitter/X
            $table->string('instagram_id')->nullable()->unique();

            // Optional: provider name (last used login method)
            $table->string('provider')->nullable(); // google, facebook, x, instagram

            // SaaS fields
            $table->string('plan')->default('free'); // free, pro, enterprise
            $table->boolean('is_active')->default(true);

            // Security
            $table->rememberToken();

            $table->timestamps();

            // Indexes for performance
            $table->index('email');
            $table->index('provider');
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
