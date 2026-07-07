<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskCommentRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskCommentController extends Controller
{
    // GET /tasks/{task}/comments — full comment thread for a task
    public function index(Task $task): View
    {
        $this->authorize('comment', $task); // same ownership rule as posting

        return view('comments.index', [
            'task'     => $task,
            'comments' => $task->comments()->with('user.role')->get(), // uses Task::comments() (ordered asc)
        ]);
    }

    // POST /tasks/{task}/comments — add a comment
    public function store(StoreTaskCommentRequest $request, Task $task): RedirectResponse
    {
        $task->comments()->create([
            'user_id' => $request->user()->id,
            'comment' => $request->validated('comment'),
        ]);

        // send back to whichever detail page the comment was posted from
        return redirect()
            ->back()
            ->with('success', 'Comment added.');
    }
}