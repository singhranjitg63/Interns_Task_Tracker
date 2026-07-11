<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Repositories\ProfileRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * ProfileController
 * Thin controller — all logic delegated to ProfileRepository.
 * Every action operates on request()->user() only, so a user can never
 * view or edit anyone else's profile.
 */
class ProfileController extends Controller
{
    public function __construct(protected ProfileRepository $profiles) {}

    /**
     * GET /profile — Profile Details page.
     */
    public function show(Request $request): View
    {
        $user = $request->user()->load('role');
        $profile = $this->profiles->getProfile($user);

        return view('profile.show', compact('user', 'profile'));
    }

    /**
     * GET /profile/edit — Edit Profile form.
     */
    // Show current user's profile, eager-loading internProfile if intern
    public function edit(Request $request): View
    {
        $user = $request->user()->load('internProfile');

        return view('profile.edit', compact('user'));
    }

    // Updates users (name/email) + intern_profiles (phone/image) together in one transaction
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data, $request) {
            $user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            // Only touch intern_profiles if this user is actually an intern
            if ($user->isIntern()) {
                $imagePath = $user->internProfile->image;

                if ($request->hasFile('image')) {
                    if ($imagePath) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $imagePath = $request->file('image')->store('intern-photos', 'public');
                }

                $user->internProfile->update([
                    'phone' => $data['phone'],
                    'image' => $imagePath,
                ]);
            }
        });

        return redirect()->route('profile.edit')->with('success', 'Profile updated.');
    }
    // GET /profile/password — dedicated "Change Password" page (separate from profile.edit)
    public function editPassword(Request $request): View
    {
        return view('profile.password', ['user' => $request->user()]);
    }

    // Change password, requires current password to match (unchanged from before)
    public function updatePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password changed.');
    }
}
