<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InternProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * InternRepository
 * All data access for intern records lives here, per your repo-pattern
 * architecture rule — the controller stays thin and only orchestrates.
 */
class InternRepository
{
    /**
     * List interns with optional search + status filter, paginated.
     * §3.2: "Show list of interns with pagination."
     *
     * @param string|null $search filters by the linked user's name/email or phone
     * @param string|null $status 'active' | 'inactive' — uses InternProfile's own scopes
     * @param int $perPage rows per page
     */
    public function list(?string $search = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = InternProfile::query()->with('user');

        // Reuse the model's own scopeActive()/scopeInactive() rather than
        // duplicating the where('status', ...) clause here.
        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'inactive') {
            $query->inactive();
        }

        // Search matches the intern's linked user (name/email) or their phone.
        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // withQueryString() keeps ?search=&status= in the pagination links.
        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * Fetch one intern profile (with its user) for the show/edit screens.
     */
    public function show(int $internProfileId): InternProfile
    {
        return InternProfile::with('user')->findOrFail($internProfileId);
    }

    /**
     * Create a new intern: makes a User (role = intern) and its InternProfile
     * in one DB transaction, so a failure never leaves an orphaned user.
     *
     * @param array{name:string,email:string,phone:string,joining_date:string,status:string} $data
     */
    public function create(array $data): InternProfile
    {
        return DB::transaction(function () use ($data) {
            $internRoleId = Role::intern()->value('id');

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                // Default password for newly added interns; Team Lead should
                // share this with the intern and prompt them to change it.
                'password' => Hash::make('password'),
                'role_id'  => $internRoleId,
            ]);

            return InternProfile::create([
                'user_id'      => $user->id,
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],
            ]);
        });
    }

    /**
     * Update an intern: pushes name/email onto the linked User row and
     * phone/joining_date/status onto the InternProfile row.
     *
     * @param array{name:string,email:string,phone:string,joining_date:string,status:string} $data
     */
    public function update(InternProfile $internProfile, array $data): InternProfile
    {
        return DB::transaction(function () use ($internProfile, $data) {
            $internProfile->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            $internProfile->update([
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],
            ]);

            return $internProfile->fresh('user');
        });
    }

    /**
     * Soft-delete an intern's profile and their user account together.
     * Both models use SoftDeletes, so this is recoverable, not destructive.
     */
    public function delete(InternProfile $internProfile): bool
    {
        return DB::transaction(function () use ($internProfile) {
            $internProfile->delete();
            $internProfile->user->delete();

            return true;
        });
    }

    /**
     * Flip an intern between active/inactive.
     * §3.2: "Activate or deactivate intern account."
     */
    public function toggleStatus(InternProfile $internProfile): InternProfile
    {
        $internProfile->status = $internProfile->isActive() ? 'inactive' : 'active';
        $internProfile->save();

        return $internProfile;
    }
}