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
        Schema::create('intern_profiles', function (Blueprint $table) {
            // Primary key
            $table->id();
 
            // FOREIGN KEY: user_id
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
 
            // PHONE NUMBER
            $table->string('phone');
 
            //  JOINING DATE
            $table->date('joining_date');
 
            /**
             * STATUS — CRITICAL BUSINESS RULE COLUMN
             * 'active'   → intern can be assigned tasks, can log in and submit work.
             * 'inactive' → intern cannot receive new tasks. Existing tasks remain.
             */
            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->index();
 
            // Audit timestamps
            $table->timestamps();
 
            // SOFT DELETES
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_profiles');
    }
};
