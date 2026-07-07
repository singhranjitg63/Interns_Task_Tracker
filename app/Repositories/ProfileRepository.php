<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InternProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * ProfileRepository
 * Simple repository (no interface) holding all profile business logic,
 * so ProfileController stays thin per Module 8 requirements.
 */
class ProfileRepository
{
    /**
     * Get the profile row for a user, creating one on first visit.
     * Team Leads have no intern_profiles row by default (Module 2 only
     * creates one for interns), so this lazily backfills it with
     * sensible read-only defaults (joining_date = account creation date,
     * status = active) the first time either role opens their profile.
     */
  public function getProfile(User $user): InternProfile
{
    return InternProfile::firstOrCreate(
        ['user_id' => $user->id],
        [
            'joining_date' => $user->created_at?->toDateString() ?? now()->toDateString(),
            'status'       => 'active',
            'phone'        => null, // added — Team Lead has no phone until they edit their profile
        ]
    );
}

    /**
     * Update the editable fields: name (on users), phone + photo (on intern_profiles).
     * Joining Date, Status, and Role are never touched here — read-only by design.
     */
    public function updateProfile(User $user, array $data, ?UploadedFile $photo = null): InternProfile
    {
        return DB::transaction(function () use ($user, $data, $photo) {
            $user->update(['name' => $data['name']]);

            $profile = $this->getProfile($user);
            $photoPath = $profile->profile_photo_path;

            // Replace old photo on disk only when a new one is uploaded
            if ($photo) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $photo->store('profile-photos', 'public');
            }

            $profile->update([
                'phone'               => $data['phone'],
                'profile_photo_path'  => $photoPath,
            ]);

            return $profile->fresh();
        });
    }

    /**
     * Store the new password. The User model casts 'password' => 'hashed',
     * so assigning the plain value here triggers Hash::make() automatically —
     * matches the convention already used for seeded/created users.
     */
    public function updatePassword(User $user, string $newPassword): void
    {
        $user->update(['password' => $newPassword]);
    }
}