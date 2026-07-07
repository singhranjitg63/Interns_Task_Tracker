<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\TaskReview;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewTaskRequest extends FormRequest
{
    // Only Team Lead, only on a submitted task (TaskPolicy@review)
    public function authorize(): bool
    {
        return $this->user()->can('review', $this->route('task'));
    }

    // §3.5: rejection_reason required if rejected, review_comment always optional
    public function rules(): array
    {
        return [
            'decision'         => ['required', Rule::in([
                TaskReview::DECISION_APPROVED, TaskReview::DECISION_REJECTED,
            ])],
            'review_comment'   => ['nullable', 'string'],
            'rejection_reason' => ['required_if:decision,' . TaskReview::DECISION_REJECTED, 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'rejection_reason.required_if' => 'A rejection reason is required when rejecting a submission.',
        ];
    }
}