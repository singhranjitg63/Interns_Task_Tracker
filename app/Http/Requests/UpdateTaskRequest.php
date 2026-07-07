<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * UpdateTaskRequest
 * Same field rules as StoreTaskRequest. Authorization additionally blocks
 * edits once the task is approved, via TaskPolicy@update + isEditable().
 */
class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Task $task route-model-bound as {task} */
        $task = $this->route('task');

        return $this->user()->can('update', $task);
    }

    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['required', 'string'],
            'assigned_intern_id'  => [
                'required',
                'integer',
                Rule::exists('intern_profiles', 'user_id')->where('status', 'active'),
            ],
            'priority'            => ['required', Rule::in([
                Task::PRIORITY_LOW, Task::PRIORITY_MEDIUM, Task::PRIORITY_HIGH,
            ])],
            'deadline'            => ['required', 'date', 'after_or_equal:today'],
            'attachment'          => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg', 'max:5120'],
        ];
    }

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