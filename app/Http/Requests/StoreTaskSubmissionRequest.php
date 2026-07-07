<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreTaskSubmissionRequest
 * §3.4 submission field table: Note required, File required
 * (pdf/doc/docx/zip/png/jpg). "Task must belong to logged-in intern"
 * is enforced in authorize() via TaskPolicy@submit, not duplicated here.
 */
class StoreTaskSubmissionRequest extends FormRequest
{
    /**
     * Confirms: the task is assigned to this intern AND the task is
     * still submittable (pending / in_progress / rejected).
     */
    public function authorize(): bool
    {
        $task = $this->route('task'); // route-model-bound Task

        return $this->user()->can('submit', $task);
    }

    /**
     * §3.4: Submission Note required, Submission File required,
     * restricted to pdf, doc, docx, zip, png, or jpg.
     */
    public function rules(): array
    {
        return [
            'note' => ['required', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,zip,png,jpg', 'max:10240'],
        ];
    }

    /**
     * Friendly messages per §11.
     */
    public function messages(): array
    {
        return [
            'note.required' => 'Please add a note describing your submission.',
            'file.required' => 'Please attach a file with your submission.',
            'file.mimes'    => 'File must be a PDF, DOC, DOCX, ZIP, PNG, or JPG.',
            'file.max'      => 'File must not exceed 10MB.',
        ];
    }
}