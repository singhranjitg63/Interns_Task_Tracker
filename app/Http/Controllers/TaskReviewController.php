<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReviewTaskRequest;
use App\Models\Task;
use App\Repositories\ReviewRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskReviewController extends Controller
{
    public function __construct(protected ReviewRepository $reviews)
    {
    }

    // GET /tasks/{task}/review — show the review screen
    public function create(Task $task): View
    {
        $this->authorize('review', $task);

        return view('tasks.review', [
            'task'       => $task->load(['assignedIntern', 'latestSubmission']),
            'submission' => $task->latestSubmission,
        ]);
    }

    // POST /tasks/{task}/review — submit approve/reject decision
    public function store(ReviewTaskRequest $request, Task $task): RedirectResponse
    {
        $this->reviews->submitReview($task, $request->user()->id, $request->validated());

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Review submitted.');
    }
}