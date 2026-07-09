<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Adds a nullable storage-path column for the intern's uploaded avatar.
    public function up(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->string('image')->nullable()->after('status');
        });
    }

    // Reverses the column addition.
    public function down(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};