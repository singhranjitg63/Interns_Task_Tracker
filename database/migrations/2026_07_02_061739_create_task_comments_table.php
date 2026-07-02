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
        Schema::create('task_comments', function (Blueprint $table) {
            // Primary key
            $table->id();
 
            /**
             * TASK FK
             * Which task this comment belongs to.
             */
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
 
            /**
             * USER FK (commenter — either Team Lead or Intern)
             * cascadeOnDelete: if the user account is hard-deleted,
             */
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
 
            /**
             * COMMENT TEXT
             * The actual comment body.
             */
            $table->string('comment', 1000);
 
            // Audit timestamps
            // created_at is used to display "X minutes ago" in the comment thread.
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
        Schema::dropIfExists('task_comments');
    }
};
