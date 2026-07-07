<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Adds a nullable photo path column reused by both roles' profile page
    public function up(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->string('profile_photo_path')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->dropColumn('profile_photo_path');
        });
    }
};