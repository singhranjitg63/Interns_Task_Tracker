<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInternRequest extends FormRequest
{
    public function authorize(): bool
    {
        $internProfile = $this->route('intern');

        return $this->user()->can('update', $internProfile);
    }

    // image added for Module 2 photo support
    public function rules(): array
    {
        $internProfile = $this->route('intern');

        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($internProfile->user_id)],
            'phone'        => ['required', 'string', 'max:20'],
            'joining_date' => ['required', 'date'],
            'status'       => ['required', Rule::in(['active', 'inactive'])],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered to another user.',
            'status.in'    => 'Status must be Active or Inactive.',
            'image.mimes'  => 'Photo must be a JPG or PNG.',
            'image.max'    => 'Photo must not exceed 2MB.',
        ];
    }
}