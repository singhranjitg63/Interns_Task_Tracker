<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Team Leads get an auto-created intern_profiles row (Module 8) with no
    // phone yet — phone must be nullable to allow that until they set one.
    public function up(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('intern_profiles', function (Blueprint $table) {
            $table->string('phone')->nullable(false)->change();
        });
    }
};