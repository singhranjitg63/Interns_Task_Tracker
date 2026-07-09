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
    // list() now only ever returns InternProfiles whose linked user actually has the Intern role —
// a defensive check, not just an assumption that intern_profiles never contains a Team Lead
public function list(?string $search = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator
{
    $query = InternProfile::query()
        ->with('user')
        ->whereHas('user', function ($q) {
            $q->whereHas('role', fn ($r) => $r->where('role_name', Role::INTERN));
        });

    if ($status === 'active') {
        $query->active();
    } elseif ($status === 'inactive') {
        $query->inactive();
    }

    if ($search !== null && $search !== '') {
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('phone', 'like', "%{$search}%");
        });
    }

    return $query->latest()->paginate($perPage)->withQueryString();
}

    public function show(int $internProfileId): InternProfile
    {
        return InternProfile::with('user')->findOrFail($internProfileId);
    }

    // Creates User + InternProfile together; stores uploaded image (if any) on the public disk
    public function create(array $data, ?UploadedFile $image = null): InternProfile
    {
        return DB::transaction(function () use ($data, $image) {
            $internRoleId = Role::query()->intern()->value('id');

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role_id'  => $internRoleId,
            ]);

            return InternProfile::create([
                'user_id'      => $user->id,
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],
                'image'        => $image?->store('intern-photos', 'public'),
            ]);
        });
    }

    // Updates User + InternProfile together; replaces stored image (deleting the old file) if a new one was uploaded
    public function update(InternProfile $internProfile, array $data, ?UploadedFile $image = null): InternProfile
    {
        return DB::transaction(function () use ($internProfile, $data, $image) {
            $internProfile->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            $imagePath = $internProfile->image;

            if ($image) {
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $image->store('intern-photos', 'public');
            }

            $internProfile->update([
                'phone'        => $data['phone'],
                'joining_date' => $data['joining_date'],
                'status'       => $data['status'],
                'image'        => $imagePath,
            ]);

            return $internProfile->fresh('user');
        });
    }

    public function delete(InternProfile $internProfile): bool
    {
        return DB::transaction(function () use ($internProfile) {
            if ($internProfile->image) {
                Storage::disk('public')->delete($internProfile->image);
            }

            $internProfile->delete();
            $internProfile->user->delete();

            return true;
        });
    }

    public function toggleStatus(InternProfile $internProfile): InternProfile
    {
        $internProfile->status = $internProfile->isActive() ? 'inactive' : 'active';
        $internProfile->save();

        return $internProfile;
    }
}