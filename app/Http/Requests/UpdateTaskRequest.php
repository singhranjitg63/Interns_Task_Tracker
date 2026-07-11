<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * UpdateTaskRequest
 *
 * This Request class is responsible for:
 * 1. Checking whether the logged-in user is allowed to update the task.
 * 2. Validating all form input before the controller executes.
 *
 * If validation fails, Laravel automatically redirects back
 * with validation errors.
 */
class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine whether the current user can update this task.
     *
     * Laravel automatically gets the Task model from the route
     * using Route Model Binding.
     *
     * Example:
     * Route::put('/tasks/{task}', ...)
     *
     * The TaskPolicy@update() method is called here.
     *
     * Returns:
     * true  = User is authorized
     * false = Laravel returns 403 Forbidden
     */
    public function authorize(): bool
    {
        /** @var Task $task */
        $task = $this->route('task');

        // Check TaskPolicy update permission
        return $this->user()->can('update', $task);
    }

    /**
     * Validation rules for updating a task.
     *
     * These rules run automatically before the controller method.
     */
    public function rules(): array
    {
        return [

            // Task title is required
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            // Task description is required
            'description' => [
                'required',
                'string',
            ],

            // Assigned intern
            'assigned_intern_id' => [

                // Required field
                'required',

                // Must be an integer
                'integer',

                // Must exist in intern_profiles table
                // Only active interns can be selected
                Rule::exists('intern_profiles', 'user_id')
                    ->where('status', 'active'),
            ],

            // Task priority
            'priority' => [

                'required',

                // Only allow predefined priority values
                Rule::in([
                    Task::PRIORITY_LOW,
                    Task::PRIORITY_MEDIUM,
                    Task::PRIORITY_HIGH,
                ]),
            ],

            // Deadline
            'deadline' => [

                'required',

                // Must be a valid date
                'date',

                // Cannot be a past date
                'after_or_equal:today',
            ],

            // Optional attachment
            'attachment' => [

                // File is optional
                'nullable',

                // Must be an uploaded file
                'file',

                // Allowed file formats
                'mimes:pdf,doc,docx,png,jpg',

                // Maximum size: 5120 KB (5 MB)
                'max:5120',
            ],
        ];
    }

    /**
     * Custom validation error messages.
     *
     * These messages replace Laravel's default messages
     * for a better user experience.
     */
    public function messages(): array
    {
        return [

            // Invalid intern selection
            'assigned_intern_id.exists' =>
                'Please select an active intern to assign this task to.',

            // Invalid deadline
            'deadline.after_or_equal' =>
                'Deadline must be today or a future date.',

            // Invalid file type
            'attachment.mimes' =>
                'Attachment must be a PDF, DOC, DOCX, PNG, or JPG file.',

            // File size exceeded
            'attachment.max' =>
                'Attachment must not exceed 5MB.',
        ];
    }
}