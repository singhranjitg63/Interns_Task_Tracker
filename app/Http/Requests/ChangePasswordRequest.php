<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ChangePasswordRequest
 * Validates the "Change Password" form. The built-in `current_password`
 * rule verifies the current password against the authenticated user —
 * this is what satisfies "verify current password" without any
 * validation logic living in the controller.
 */
class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.confirmed'                => 'The new password confirmation does not match.',
        ];
    }
}