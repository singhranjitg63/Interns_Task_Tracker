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
        Schema::create('task_submissions', function (Blueprint $table) {
            // Primary key
            $table->id();
 
            /**
             * TASK FK
             * Which task this submission belongs to.
             */
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
 
            /**
             * INTERN FK
             * Who submitted this work.
             */
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
 
            /**
             * SUBMISSION NOTE
             * Required text the intern writes to explain their submission.
             */
            $table->text('note');
 
            /**
             * SUBMITTED FILE PATH
             * Path to the uploaded file on Laravel Storage disk.
             */
            $table->string('file_path');
 
            /**
             * SUBMITTED AT
             * Explicit timestamp rather than relying on created_at alone.
             */
            $table->timestamp('submitted_at')->useCurrent();
 
            // Audit timestamps (created_at = same as submitted_at in practice,
            // but we keep both for consistency with all other tables)
            $table->timestamps();
 
            /**
             * SOFT DELETES
             */
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_submissions');
    }
};
