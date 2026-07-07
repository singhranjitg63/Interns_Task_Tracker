<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Repositories\ProfileRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ProfileController
 * Thin controller — all logic delegated to ProfileRepository.
 * Every action operates on request()->user() only, so a user can never
 * view or edit anyone else's profile.
 */
class ProfileController extends Controller
{
    public function __construct(protected ProfileRepository $profiles)
    {
    }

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
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $this->profiles->getProfile($user);

        return view('profile.edit', compact('user', 'profile'));
    }

    /**
     * PUT /profile — apply profile updates (name, phone, photo).
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->profiles->updateProfile(
            $request->user(),
            $request->validated(),
            $request->file('photo'),
        );

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    /**
     * GET /profile/password — Change Password form.
     */
    public function editPassword(): View
    {
        return view('profile.password');
    }

    /**
     * PUT /profile/password — apply the new password.
     */
    public function updatePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $this->profiles->updatePassword($request->user(), $request->validated('password'));

        return redirect()->route('profile.show')->with('success', 'Password changed successfully.');
    }
}