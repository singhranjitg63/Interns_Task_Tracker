<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TaskSubmission;
use App\Models\User;

/**
 * TaskSubmissionPolicy
 * Governs who can view/download a submission file: the intern who
 * submitted it, or any Team Lead (who needs it to review the work).
 */
class TaskSubmissionPolicy
{
    public function view(User $user, TaskSubmission $submission): bool
    {
        return $user->isTeamLead() || $submission->intern_id === $user->id;
    }
}