<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\InternProfile;
use App\Models\User;

/**
 * InternPolicy
 * Doc §3.1: "Team Lead should be able to manage intern records."
 * Every gate here is Team-Lead-only — interns never manage other interns' profiles.
 */
class InternPolicy
{
    /**
     * Can the user see the intern list page (interns.index)?
     * Only Team Leads manage interns per §3.2.
     */
    public function viewAny(User $user): bool
    {
        return $user->isTeamLead();
    }

    /**
     * Can the user view a single intern's profile (interns.show)?
     */
    public function view(User $user, InternProfile $internProfile): bool
    {
        return $user->isTeamLead();
    }

    /**
     * Can the user add a new intern (interns.create / interns.store)?
     */
    public function create(User $user): bool
    {
        return $user->isTeamLead();
    }

    /**
     * Can the user edit an intern's details or toggle their status
     * (interns.edit / interns.update / interns.toggle-status)?
     */
    public function update(User $user, InternProfile $internProfile): bool
    {
        return $user->isTeamLead();
    }

    /**
     * Can the user remove an intern record (interns.destroy)?
     */
    public function delete(User $user, InternProfile $internProfile): bool
    {
        return $user->isTeamLead();
    }
}