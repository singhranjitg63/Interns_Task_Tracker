<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InternProfile;
use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * TaskCommentRepository
 * Query logic for the Comments nav pages (intern list + grouped chat view).
 * The existing per-task thread (comments/_section.blade.php) and store()
 * validation are untouched — this only adds the two new list queries.
 */
class TaskCommentRepository
{
    public function __construct(protected InternRepository $interns)
    {
    }

    /**
     * Team Lead Step 1: every intern, with an active-task count and the
     * timestamp of their most recent comment activity (or null if none).
     * Reuses InternRepository::list() for the base paginated set, then
     * decorates each row — no query logic duplicated from Module 2.
     */
    public function getInternsWithCommentSummary(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $interns = $this->interns->list(search: $search, perPage: $perPage);

        return $interns->through(function (InternProfile $intern) {
            $intern->active_task_count = Task::forIntern($intern->user_id)
                ->whereNotIn('status', [Task::STATUS_APPROVED, Task::STATUS_REJECTED])
                ->count();

            $intern->last_comment_at = TaskComment::whereHas(
                'task',
                fn ($q) => $q->where('assigned_intern_id', $intern->user_id)
            )->latest('created_at')->value('created_at');

            return $intern;
        });
    }

    /**
     * Team Lead Step 2 + Intern's own view: all of one intern's tasks that
     * have at least one comment, each with its comments eager-loaded
     * oldest-first (ready for the grouped chat layout in thread.blade.php).
     *
     * @param int $internUserId the intern's users.id (matches Task::assigned_intern_id)
     */
    public function getCommentedTasksForIntern(int $internUserId): Collection
    {
        return Task::forIntern($internUserId)
            ->whereHas('comments')
            ->with(['comments.user.role'])
            ->get();
    }
}