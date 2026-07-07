<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Task;
use App\Models\TaskReview;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;



class ReviewRepository
{

    /**
     * Paginated review history, scoped by role: Team Lead sees every review;
     * Intern sees only reviews on tasks assigned to them (via the task
     * relationship, since TaskReview has no intern_id of its own). Supports
     * decision, intern, and date-range filters.
     *
     * @param array{decision?:string,intern_id?:int,date_from?:string,date_to?:string} $filters
     */
    public function getReviewHistory(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = TaskReview::query()->with(['task.assignedIntern', 'reviewer']);

        // Role scoping — intern only ever sees reviews on their own tasks
        if ($user->isIntern()) {
            $query->whereHas('task', fn($q) => $q->where('assigned_intern_id', $user->id));
        } elseif (! empty($filters['intern_id'])) {
            // Team Lead may optionally narrow to one intern's reviews
            $query->whereHas('task', fn($q) => $q->where('assigned_intern_id', $filters['intern_id']));
        }

        // Decision filter — reuses the model's own approved()/rejected() scopes
        if (! empty($filters['decision'])) {
            match ($filters['decision']) {
                TaskReview::DECISION_APPROVED => $query->approved(),
                TaskReview::DECISION_REJECTED => $query->rejected(),
                default => null,
            };
        }

        // Date range filter on reviewed_at
        if (! empty($filters['date_from'])) {
            $query->whereDate('reviewed_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('reviewed_at', '<=', $filters['date_to']);
        }

        return $query->latest('reviewed_at')->paginate(10)->withQueryString();
    }
    /**
     * Create the review record and flip the task status to match the decision.
     * §3.5: approve → Task::STATUS_APPROVED (read-only from then on via isApproved());
     * reject → Task::STATUS_REJECTED (intern can resubmit).
     */

    public function submitReview(Task $task, int $reviewerId, array $data): TaskReview
    {
        return DB::transaction(function () use ($task, $reviewerId, $data) {
            $submission = $task->latestSubmission; // the submission being judged

            $review = TaskReview::create([
                'task_id'            => $task->id,
                'task_submission_id' => $submission->id,
                'reviewer_id'        => $reviewerId,
                'decision'           => $data['decision'],
                'review_comment'     => $data['review_comment'] ?? null,
                'rejection_reason'   => $data['decision'] === TaskReview::DECISION_REJECTED
                    ? $data['rejection_reason']
                    : null,
                'reviewed_at'        => now(),
            ]);

            $task->update([
                'status' => $data['decision'] === TaskReview::DECISION_APPROVED
                    ? Task::STATUS_APPROVED
                    : Task::STATUS_REJECTED,
            ]);


            return $review;
        });
    }
}
