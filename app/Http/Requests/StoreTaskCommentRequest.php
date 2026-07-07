<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskCommentRequest extends FormRequest
{
    // Intern → only own tasks; Team Lead → only managed tasks (TaskPolicy@comment)
    public function authorize(): bool
    {
        return $this->user()->can('comment', $this->route('task'));
    }

    // §3.6: comment required, max 1000 chars
    public function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'Please enter a comment.',
            'comment.max'      => 'Comments cannot exceed 1000 characters.',
        ];
    }
}