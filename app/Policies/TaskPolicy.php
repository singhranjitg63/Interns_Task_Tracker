<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isTeamLead();
    }

    public function view(User $user, Task $task): bool
    {
        return $user->isTeamLead() || $task->assigned_intern_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isTeamLead();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isTeamLead() && $task->isEditable();
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isTeamLead() && $task->isEditable();
    }

    /**
     * NEW — §3.4: "Change task status from Pending to In Progress."
     * Only the assigned intern can start their own task, and only while pending.
     */
    public function start(User $user, Task $task): bool
    {
        return $task->assigned_intern_id === $user->id && $task->isPending();
    }

    /**
     * NEW — §3.4: submit / resubmit work.
     * Only the assigned intern, and only while Task::isSubmittable()
     * (pending, in_progress, or rejected) allows it.
     */
    public function submit(User $user, Task $task): bool
    {
        return $task->assigned_intern_id === $user->id && $task->isSubmittable();
    }

    // add this method inside TaskPolicy

    /**
     * Only Team Lead reviews, and only tasks awaiting review.
     */
    public function review(User $user, Task $task): bool
    {
        return $user->isTeamLead() && $task->isSubmitted();
    }

    // add inside TaskPolicy — same ownership rule as view(): intern on their own task, Team Lead on any task
    public function comment(User $user, Task $task): bool
    {
        return $user->isTeamLead() || $task->assigned_intern_id === $user->id;
    }
}
