<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\InternProfile;
use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TaskController
 * Team-Lead-only task CRUD (doc §3.3). Authorization via TaskPolicy,
 * data access via TaskRepository — controller only orchestrates.
 */
class TaskController extends Controller
{
    public function __construct(protected TaskRepository $tasks)
    {
    }

    /**
     * GET /tasks
     * Paginated task list filtered by status/priority/intern/deadline.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Task::class);

        $tasks = $this->tasks->list([
            'status'    => $request->string('status')->toString() ?: null,
            'priority'  => $request->string('priority')->toString() ?: null,
            'intern_id' => $request->integer('intern_id') ?: null,
            'deadline'  => $request->string('deadline')->toString() ?: null,
        ]);

        // Active interns only, for the filter dropdown — matches §3.3
        // "assigned intern must be an active intern" business rule.
        $interns = InternProfile::active()->with('user')->get();

        return view('tasks.index', compact('tasks', 'interns'));
    }

    /**
     * GET /tasks/create
     */
    public function create(): View
    {
        $this->authorize('create', Task::class);

        $interns = InternProfile::active()->with('user')->get();

        return view('tasks.create', compact('interns'));
    }

    /**
     * POST /tasks
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->tasks->create(
            $request->validated(),
            createdBy: $request->user()->id,
            attachment: $request->file('attachment'),
        );

        return redirect()->route('tasks.index')->with('success', 'Task created and assigned.');
    }

    /**
     * GET /tasks/{task}
     */
    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('tasks.show', ['task' => $this->tasks->show($task->id)]);
    }

    /**
     * GET /tasks/{task}/edit
     * Blocked automatically once the task is approved, via TaskPolicy.
     */
    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        $interns = InternProfile::active()->with('user')->get();

        return view('tasks.edit', compact('task', 'interns'));
    }

    /**
     * PUT/PATCH /tasks/{task}
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->tasks->update(
            $task,
            $request->validated(),
            attachment: $request->file('attachment'),
        );

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    /**
     * DELETE /tasks/{task}
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->tasks->delete($task);

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}