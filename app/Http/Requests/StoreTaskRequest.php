<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * StoreTaskRequest
 * Validates the "Create Task" form (doc §3.3 field table).
 */
class StoreTaskRequest extends FormRequest
{
    /**
     * Only a Team Lead may create tasks.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Task::class);
    }

    /**
     * §3.3: Title/Description required, assigned intern must be an ACTIVE
     * intern, priority in {low,medium,high}, deadline today-or-future,
     * attachment optional and restricted to pdf/doc/docx/png/jpg.
     */
    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['required', 'string'],
            'assigned_intern_id'  => [
                'required',
                'integer',
                // Confirms the chosen user_id belongs to an intern_profiles
                // row with status = active — enforces "must be an active intern".
                Rule::exists('intern_profiles', 'user_id')->where('status', 'active'),
            ],
            'priority'            => ['required', Rule::in([
                Task::PRIORITY_LOW, Task::PRIORITY_MEDIUM, Task::PRIORITY_HIGH,
            ])],
            'deadline'            => ['required', 'date', 'after_or_equal:today'],
            'attachment'          => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg', 'max:5120'],
        ];
    }

    /**
     * Friendly messages per §11 ("clear and user-friendly" validation).
     */
    public function messages(): array
    {
        return [
            'assigned_intern_id.exists' => 'Please select an active intern to assign this task to.',
            'deadline.after_or_equal'   => 'Deadline must be today or a future date.',
            'attachment.mimes'          => 'Attachment must be a PDF, DOC, DOCX, PNG, or JPG file.',
            'attachment.max'            => 'Attachment must not exceed 5MB.',
        ];
    }
}