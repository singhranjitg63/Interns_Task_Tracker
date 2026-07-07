<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * InternTaskController
 * §3.4 Intern Task Panel — intern only ever sees tasks assigned to them.
 */
class InternTaskController extends Controller
{
    /**
     * GET /my-tasks
     * Intern's own paginated task list. Reuses Task's own scopes so the
     * query logic isn't duplicated from TaskRepository.
     */
    public function index(Request $request): View
    {
        $tasks = Task::query()
            ->forIntern($request->user()->id)
            ->when($request->filled('status'), fn ($q) => $q->byStatus($request->string('status')->toString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('my-tasks.index', compact('tasks'));
    }

    /**
     * GET /my-tasks/{task}
     * Task detail page — shows correct action button based on
     * Task::isPending() / isInProgress() / isSubmittable(), per the mockup.
     */
    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('my-tasks.show', [
            'task' => $task->load(['creator', 'submissions.review', 'latestSubmission.review']),
        ]);
    }

    /**
     * PATCH /my-tasks/{task}/start
     * §3.4: "Change task status from Pending to In Progress."
     */
    public function start(Task $task): RedirectResponse
    {
        $this->authorize('start', $task);

        $task->update(['status' => Task::STATUS_IN_PROGRESS]);

        return redirect()
            ->route('my-tasks.show', $task)
            ->with('success', 'Task started — status set to In Progress.');
    }
}