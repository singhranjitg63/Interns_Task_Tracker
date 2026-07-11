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
    // Returns paginated review history: Team Lead sees all reviews, Intern (if ever reused) is auto-scoped to their own tasks.
    // Filters: decision (approved/rejected), reviewer_id, and a reviewed_at date range — all via existing model scopes.
    public function getReviewHistory($user, array $filters = [], int $perPage = 10)
    {
        $query = TaskReview::query()->with(['task.assignedIntern', 'reviewer']);

        // Access scoping: Team Lead sees everything; Intern (kept for reuse) only sees reviews on their own tasks.
        if ($user->isIntern()) {
            $query->whereHas('task', fn($q) => $q->forIntern($user->id));
        }

        if (! empty($filters['decision']) && $filters['decision'] === TaskReview::DECISION_APPROVED) {
            $query->approved();
        } elseif (! empty($filters['decision']) && $filters['decision'] === TaskReview::DECISION_REJECTED) {
            $query->rejected();
        }

        if (! empty($filters['reviewer_id'])) {
            $query->byReviewer((int) $filters['reviewer_id']);
        }

        if (! empty($filters['intern_id'])) {
            $query->whereHas('task', fn($q) => $q->forIntern((int) $filters['intern_id']));
        }

        if (! empty($filters['from'])) {
            $query->whereDate('reviewed_at', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('reviewed_at', '<=', $filters['to']);
        }

        return $query->latest('reviewed_at')->paginate($perPage)->withQueryString();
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
