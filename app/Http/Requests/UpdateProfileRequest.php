<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Phone required only for Intern (Team Lead has no phone field); email unique excluding self; image optional
    public function rules(): array
    {
        $user = $this->user();

        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => [$user->isIntern() ? 'required' : 'nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered to another user.',
            'phone.required' => 'Phone number is required.',
            'image.mimes' => 'Photo must be a JPG or PNG.',
            'image.max'   => 'Photo must not exceed 2MB.',
        ];
    }
}