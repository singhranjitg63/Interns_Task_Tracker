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
       Schema::create('tasks', function (Blueprint $table) {
            // Primary key
            $table->id();
 
            /**
             * TASK TITLE
             * Short, descriptive title shown in task lists and dashboards.
             */
            $table->string('title');
 
            /**
             * TASK DESCRIPTION
             * Full instructions for the intern. Stored as TEXT to allow
             */
            $table->text('description');
 
            /**
             * CREATED BY (Team Lead FK)
             * Tracks which Team Lead created the task.
             */
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
 
            /**
             * ASSIGNED INTERN FK
             * The intern responsible for completing this task.
             */
            $table->foreignId('assigned_intern_id')->constrained('users')->restrictOnDelete();
 
            /**
             * PRIORITY
             * Sets urgency level. Used for filtering and color-coding in UI.
             */
            $table->enum('priority', ['low', 'medium', 'high'])->index();
 
            /**
             * DEADLINE
             * Date by which the task must be submitted.
             */
            $table->date('deadline')->index();
 
            /**
             * STATUS — WORKFLOW STATE MACHINE
             * Represents the current state of the task lifecycle:
             */
            $table->enum('status', [
                'pending',
                'in_progress',
                'submitted',
                'approved',
                'rejected',
            ])->default('pending')->index();
 
            /**
             * ATTACHMENT PATH (optional)
             * Team Lead can upload a reference document when creating a task.
             */
            $table->string('attachment_path')->nullable();
 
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
        Schema::dropIfExists('tasks');
    }
};
