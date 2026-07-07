<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\InternProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * UpdateInternRequest
 * Validates the "Edit Intern" form. Same rules as Store, except the
 * email-unique check ignores the intern's own current user row.
 */
class UpdateInternRequest extends FormRequest
{
    /**
     * Only a Team Lead may edit this specific intern.
     * Delegates to InternPolicy@update.
     */
    public function authorize(): bool
    {
        /** @var InternProfile $internProfile route-model-bound as {intern} */
        $internProfile = $this->route('intern');

        return $this->user()->can('update', $internProfile);
    }

    /**
     * Same field rules as StoreInternRequest, but email uniqueness
     * ignores this intern's own user_id so re-saving unchanged data passes.
     */
    public function rules(): array
    {
        /** @var InternProfile $internProfile */
        $internProfile = $this->route('intern');

        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($internProfile->user_id),
            ],
            'phone'        => ['required', 'string', 'max:20'],
            'joining_date' => ['required', 'date'],
            'status'       => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    /**
     * Friendly, specific messages per §11.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered to another user.',
            'status.in'    => 'Status must be Active or Inactive.',
        ];
    }
}