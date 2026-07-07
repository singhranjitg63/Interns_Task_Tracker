<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateProfileRequest
 * Validates the "Edit Profile" form. Only name, phone, and photo are
 * editable — joining_date/status/role are never accepted here.
 */
class UpdateProfileRequest extends FormRequest
{
    // Always the logged-in user editing their own profile — no route param to check
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            // §10: jpg, jpeg, png, webp — max 2MB
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.mimes' => 'Profile photo must be a JPG, JPEG, PNG, or WEBP file.',
            'photo.max'   => 'Profile photo must not exceed 2MB.',
        ];
    }
}
