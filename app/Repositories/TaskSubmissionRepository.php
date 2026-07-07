<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * TaskSubmissionRepository
 * All submission data access lives here. Files are stored on the
 * 'local' (private) disk — submissions are only visible to the owning
 * intern and Team Leads, never via a public URL.
 */
class TaskSubmissionRepository
{
    public function getSubmissionHistory(User $user, array $filters = []): LengthAwarePaginator
{
    $query = TaskSubmission::query()->with(['task', 'intern', 'review']);

    // Role scoping — this is the only access control needed for this list
    if ($user->isIntern()) {
        $query->byIntern($user->id);
    } elseif (! empty($filters['intern_id'])) {
        // Team Lead may optionally narrow to one intern
        $query->byIntern((int) $filters['intern_id']);
    }

    // Status filter — "pending" means no review row yet; others check the decision
    if (! empty($filters['status'])) {
        match ($filters['status']) {
            'pending'  => $query->pendingReview(),
            'approved' => $query->whereHas('review', fn ($q) => $q->approved()),
            'rejected' => $query->whereHas('review', fn ($q) => $q->rejected()),
            default    => null,
        };
    }

    return $query->latest('submitted_at')->paginate(10)->withQueryString();
}
    /**
     * Create a new submission for a task and flip the task's status to
     * 'submitted' — covers both first-time submission and resubmission
     * after rejection (both are allowed by Task::isSubmittable()).
     */
    public function create(Task $task, int $internId, array $data, UploadedFile $file): TaskSubmission
    {
        return DB::transaction(function () use ($task, $internId, $data, $file) {
            $submission = TaskSubmission::create([
                'task_id'      => $task->id,
                'intern_id'    => $internId,
                'note'         => $data['note'],
                'file_path'    => $file->store('task-submissions', 'local'),
                'submitted_at' => now(),
            ]);

            $task->update(['status' => Task::STATUS_SUBMITTED]);

            return $submission;
        });
    }

    /**
     * Fetch one submission with its task + review for the detail/review screens.
     */
    public function show(int $submissionId): TaskSubmission
    {
        return TaskSubmission::with(['task', 'intern', 'review'])->findOrFail($submissionId);
    }
}