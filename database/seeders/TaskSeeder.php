<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TaskReview;
use App\Models\TaskSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    // Seeds tasks AND their matching submissions/reviews, so status and related records never go out of sync
    public function run(): void
    {
        $teamLead = User::where('email', 'teamlead@internship.test')->firstOrFail();
        $intern1  = User::where('email', 'aman@gmail.com')->firstOrFail();

        DB::transaction(function () use ($teamLead, $intern1) {
            $tasks = [
                [
                    'title'              => 'Set up local development environment',
                    'description'        => 'Install PHP, Composer, and clone the repo. Confirm the app runs locally.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_LOW,
                    'deadline'           => now()->addDays(5)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
                [
                    'title'              => 'Build the login page UI',
                    'description'        => 'Implement the login form per the Bootstrap 5 mockup, including validation messages.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->addDays(3)->toDateString(),
                    'status'             => Task::STATUS_IN_PROGRESS,
                ],
                [
                    'title'              => 'Write unit tests for TaskRepository',
                    'description'        => 'Cover list(), store(), update(), and delete() with PHPUnit tests.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->addDays(2)->toDateString(),
                    'status'             => Task::STATUS_SUBMITTED,
                    // has a submission, no review yet — awaiting Team Lead decision
                    'submission_note'    => 'Added tests covering all repository methods. All passing locally.',
                ],
                [
                    'title'              => 'Create the intern onboarding checklist',
                    'description'        => 'Document the steps a new intern follows in their first week.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_LOW,
                    'deadline'           => now()->subDays(1)->toDateString(),
                    'status'             => Task::STATUS_APPROVED,
                    'submission_note'    => 'Checklist drafted as a markdown file, covers first 5 days.',
                    'review_decision'    => TaskReview::DECISION_APPROVED,
                    'review_comment'     => 'Clear and thorough — nice work.',
                ],
                [
                    'title'              => 'Fix pagination bug on task list',
                    'description'        => 'Pagination links break when filters are combined with search.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->addDays(1)->toDateString(),
                    'status'             => Task::STATUS_REJECTED,
                    'submission_note'    => 'Fixed by adding withQueryString() to the paginator.',
                    'review_decision'    => TaskReview::DECISION_REJECTED,
                    'rejection_reason'   => 'Fix works for search, but breaks again when the status filter is added too. Please retest all filter combinations together.',
                ],
                [
                    'title'              => 'Update README with setup instructions',
                    'description'        => 'Add .env.example values and step-by-step local setup instructions.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->subDays(3)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
            ];

            foreach ($tasks as $taskData) {
                // pull out the submission/review-only keys before creating the Task row
                $submissionNote  = $taskData['submission_note'] ?? null;
                $reviewDecision  = $taskData['review_decision'] ?? null;
                $reviewComment   = $taskData['review_comment'] ?? null;
                $rejectionReason = $taskData['rejection_reason'] ?? null;

                unset($taskData['submission_note'], $taskData['review_decision'], $taskData['review_comment'], $taskData['rejection_reason']);

                $task = Task::firstOrCreate(
                    ['title' => $taskData['title']],
                    array_merge($taskData, ['created_by' => $teamLead->id])
                );

                // create a matching submission for any task that's submitted/approved/rejected
                if ($submissionNote && ! $task->submissions()->exists()) {
                    $submission = TaskSubmission::create([
                        'task_id'      => $task->id,
                        'intern_id'    => $task->assigned_intern_id,
                        'note'         => $submissionNote,
                        'file_path'    => 'task-submissions/seeded-placeholder.txt', // no real file — seed data only
                        'submitted_at' => now()->subHours(random_int(2, 48)),
                    ]);

                    // create a matching review only for approved/rejected tasks
                    if ($reviewDecision && ! $task->reviews()->exists()) {
                        TaskReview::create([
                            'task_id'            => $task->id,
                            'task_submission_id' => $submission->id,
                            'reviewer_id'        => $teamLead->id,
                            'decision'           => $reviewDecision,
                            'review_comment'     => $reviewComment,
                            'rejection_reason'   => $rejectionReason,
                            'reviewed_at'        => now()->subHours(random_int(1, 24)),
                        ]);
                    }
                }
            }
        });
    }
}