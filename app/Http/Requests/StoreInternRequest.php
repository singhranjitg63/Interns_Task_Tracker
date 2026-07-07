<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\InternProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * StoreInternRequest
 * Validates the "Add Intern" form (doc §3.2 field table).
 */
class StoreInternRequest extends FormRequest
{
    /**
     * Only a Team Lead may submit this request.
     * Delegates to InternPolicy@create so the rule lives in one place.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', InternProfile::class);
    }

    /**
     * §3.2 table: Name required, Email required/valid/unique,
     * Phone required, Joining Date required date, Status Active/Inactive.
     * Email is checked against users.email since each intern gets a User account.
     */
    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'        => ['required', 'string', 'max:20'],
            'joining_date' => ['required', 'date'],
            'status'       => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    /**
     * Friendly, specific messages per §11 ("clear and user-friendly" validation).
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered to another user.',
            'status.in'    => 'Status must be Active or Inactive.',
        ];
    }
}


