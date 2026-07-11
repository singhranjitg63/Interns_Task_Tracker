<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InternProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class InternRepository
{
    /**
     * Get a paginated list of interns.
     *
     * Features:
     * - Only fetch users whose role is "Intern"
     * - Search by name, email, or phone
     * - Filter by active/inactive status
     * - Return paginated results
     */
    public function list(?string $search = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        // Start building the query
        $query = InternProfile::query()

            // Load the related user to avoid extra database queries
            ->with('user')

            // Ensure only users with the Intern role are returned
            ->whereHas('user', function ($q) {
                $q->whereHas('role', fn ($r) => $r->where('role_name', Role::INTERN));
            });

        // Filter by status
        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'inactive') {
            $query->inactive();
        }

        // Search by Name, Email or Phone
        if ($search !== null && $search !== '') {

            $query->where(function ($q) use ($search) {

                // Search inside related users table
                $q->whereHas('user', function ($userQuery) use ($search) {

                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                })

                // Search inside intern_profiles table
                ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Return latest interns with pagination
        return $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get a single intern profile.
     *
     * Loads the related user information.
     */
    public function show(int $internProfileId): InternProfile
    {
        return InternProfile::with('user')->findOrFail($internProfileId);
    }

    /**
     * Create a new intern.
     *
     * Steps:
     * 1. Create User
     * 2. Assign Intern role
     * 3. Upload profile image (optional)
     * 4. Create Intern Profile
     *
     * Everything runs inside a database transaction.
     */
    public function create(array $data, ?UploadedFile $image = null): InternProfile
    {
        return DB::transaction(function () use ($data, $image) {

            // Get Intern role id
            $internRoleId = Role::query()
                ->intern()
                ->value('id');

            // Create user record
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],

                // Default password
                'password' => Hash::make('password'),

                // Assign Intern role
                'role_id'  => $internRoleId,
            ]);

            // Create Intern Profile
            return InternProfile::create([

                'user_id'      => $user->id,
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],

                // Store uploaded image if available
                'image'        => $image?->store('intern-photos', 'public'),
            ]);
        });
    }

    /**
     * Update an existing intern.
     *
     * Updates:
     * - User table
     * - Intern Profile
     * - Replace profile image if uploaded
     */
    public function update(
        InternProfile $internProfile,
        array $data,
        ?UploadedFile $image = null
    ): InternProfile {

        return DB::transaction(function () use ($internProfile, $data, $image) {

            // Update user information
            $internProfile->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            // Keep old image path
            $imagePath = $internProfile->image;

            // If new image uploaded
            if ($image) {

                // Delete old image
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }

                // Store new image
                $imagePath = $image->store('intern-photos', 'public');
            }

            // Update profile
            $internProfile->update([
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],
                'image'        => $imagePath,
            ]);

            // Reload fresh data with user relation
            return $internProfile->fresh('user');
        });
    }

    /**
     * Delete an intern.
     *
     * Steps:
     * 1. Delete profile image
     * 2. Delete Intern Profile
     * 3. Delete related User
     */
    public function delete(InternProfile $internProfile): bool
    {
        return DB::transaction(function () use ($internProfile) {

            // Delete stored image
            if ($internProfile->image) {
                Storage::disk('public')->delete($internProfile->image);
            }

            // Delete profile
            $internProfile->delete();

            // Delete user account
            $internProfile->user->delete();

            return true;
        });
    }

    /**
     * Toggle intern status.
     *
     * Active → Inactive
     * Inactive → Active
     */
    public function toggleStatus(InternProfile $internProfile): InternProfile
    {
        // Change status
        $internProfile->status = $internProfile->isActive()
            ? 'inactive'
            : 'active';

        // Save changes
        $internProfile->save();

        return $internProfile;
    }
}