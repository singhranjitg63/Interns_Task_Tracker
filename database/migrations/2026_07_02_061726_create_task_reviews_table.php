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
         Schema::create('task_reviews', function (Blueprint $table) {
            // Primary key
            $table->id();
 
            /**
             * TASK FK
             * Denormalized reference to the task (even though we have
             */
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
 
            /**
             * TASK SUBMISSION FK
             * The SPECIFIC submission this review evaluated.
             */
            $table->foreignId('task_submission_id')->constrained('task_submissions')->cascadeOnDelete();
 
            /**
             * REVIEWER FK (Team Lead)
             * Which Team Lead made this decision.
             */
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
 
            /**
             * DECISION
             * The outcome of the review.
             */
            $table->enum('decision', ['approved', 'rejected'])->index();
 
            /**
             * REVIEW COMMENT (optional for both decisions)
             * General feedback from Team Lead about the submission.
             */
            $table->text('review_comment')->nullable();
 
            /**
             * REJECTION REASON (required on rejection, null on approval)
             * Specific reason the Team Lead rejected the submission.
             */
            $table->text('rejection_reason')->nullable();
 
            /**
             * REVIEWED AT
             * Exact timestamp of the review decision.
             */
            $table->timestamp('reviewed_at')->useCurrent();
 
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
        Schema::dropIfExists('task_reviews');
    }
};
