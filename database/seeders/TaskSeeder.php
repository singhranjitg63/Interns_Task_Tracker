<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    // Seeds sample tasks across every status/priority so filters, dashboard counts, and the review flow can be tested immediately
    public function run(): void
    {
        $teamLead = User::where('email', 'teamlead@internship.test')->firstOrFail();
        $intern1  = User::where('email', 'aman@gmail.com')->firstOrFail();

        DB::transaction(function () use ($teamLead, $intern1) {
            $tasks = [
                // Pending — not started yet
                [
                    'title'              => 'Set up local development environment',
                    'description'        => 'Install PHP, Composer, and clone the repo. Confirm the app runs locally.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_LOW,
                    'deadline'           => now()->addDays(5)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
                // In Progress — intern has started
                [
                    'title'              => 'Build the login page UI',
                    'description'        => 'Implement the login form per the Bootstrap 5 mockup, including validation messages.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->addDays(3)->toDateString(),
                    'status'             => Task::STATUS_IN_PROGRESS,
                ],
                // Submitted — awaiting Team Lead review
                [
                    'title'              => 'Write unit tests for TaskRepository',
                    'description'        => 'Cover list(), store(), update(), and delete() with PHPUnit tests.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->addDays(2)->toDateString(),
                    'status'             => Task::STATUS_SUBMITTED,
                ],
                // Approved — read-only, workflow complete
                [
                    'title'              => 'Create the intern onboarding checklist',
                    'description'        => 'Document the steps a new intern follows in their first week.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_LOW,
                    'deadline'           => now()->subDays(1)->toDateString(),
                    'status'             => Task::STATUS_APPROVED,
                ],
                // Rejected — intern can resubmit
                [
                    'title'              => 'Fix pagination bug on task list',
                    'description'        => 'Pagination links break when filters are combined with search.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->addDays(1)->toDateString(),
                    'status'             => Task::STATUS_REJECTED,
                ],
                // Overdue — deadline already passed, still pending (tests scopeOverdue + dashboard "Overdue" card)
                [
                    'title'              => 'Update README with setup instructions',
                    'description'        => 'Add .env.example values and step-by-step local setup instructions.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->subDays(3)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
                [
                    'title'              => 'Design Login Page UI',
                    'description'        => 'Create a responsive login page using Bootstrap 5 matching the project design.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->addDays(2)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
                [
                    'title'              => 'Create User Profile Module',
                    'description'        => 'Develop the profile page where users can view and update their personal information.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->addDays(5)->toDateString(),
                    'status'             => Task::STATUS_IN_PROGRESS,
                ],
                [
                    'title'              => 'Implement Task Search Filter',
                    'description'        => 'Add search functionality to filter tasks by title, priority, and status.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_LOW,
                    'deadline'           => now()->addDays(7)->toDateString(),
                    'status'             => Task::STATUS_PENDING,
                ],
                [
                    'title'              => 'Fix Dashboard Statistics',
                    'description'        => 'Correct the dashboard counts for pending, completed, and rejected tasks.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_HIGH,
                    'deadline'           => now()->subDays(1)->toDateString(),
                    'status'             => Task::STATUS_SUBMITTED,
                ],
                [
                    'title'              => 'Write API Documentation',
                    'description'        => 'Prepare documentation for authentication and task management API endpoints.',
                    'assigned_intern_id' => $intern1->id,
                    'priority'           => Task::PRIORITY_MEDIUM,
                    'deadline'           => now()->addDays(10)->toDateString(),
                    'status'             => Task::STATUS_APPROVED,
                ],
            ];

            foreach ($tasks as $taskData) {
                Task::firstOrCreate(
                    ['title' => $taskData['title']], // avoid duplicate rows if seeder re-runs
                    array_merge($taskData, ['created_by' => $teamLead->id])
                );
            }
        });
    }
}
