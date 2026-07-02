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
            // Primary key — auto-incrementing bigint (Laravel default)
            $table->id();

            // Full name of the user (Team Lead or Intern)
            $table->string('name');

            // Email used for login — unique at DB level
            $table->string('email')->unique();

            // Email verification timestamp (nullable = not yet verified)
            $table->timestamp('email_verified_at')->nullable();

            // Bcrypt hashed password — never store plaintext
            $table->string('password');

            /**
             * ROLE COLUMN
             * Drives all authorization decisions: middleware, policies, gates.
             * team_lead → can manage interns, create/assign/review tasks
             * intern    → can only view/submit their own assigned tasks
             */
            $table->enum('role', ['team_lead', 'intern'])->index();

            // Standard Laravel "remember me" token
            $table->rememberToken();

            // created_at and updated_at timestamps
            $table->timestamps();

            // SOFT DELETES
            $table->softDeletes();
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
