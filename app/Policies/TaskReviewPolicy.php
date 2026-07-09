<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TaskReview;
use App\Models\User;

// Review History is Team-Lead-only, per explicit requirement — interns get no access at all.
class TaskReviewPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isTeamLead();
    }
}