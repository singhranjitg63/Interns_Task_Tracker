<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskCommentRequest;
use App\Models\InternProfile;
use App\Models\Task;
use App\Repositories\TaskCommentRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskCommentController extends Controller
{
    public function __construct(protected TaskCommentRepository $comments)
    {
    }

    // GET /tasks/{task}/comments — full comment thread for a task (unchanged)
    public function index(Task $task): View
    {
        $this->authorize('comment', $task); // same ownership rule as posting

        return view('comments.index', [
            'task'     => $task,
            'comments' => $task->comments()->with('user.role')->get(), // uses Task::comments() (ordered asc)
        ]);
    }

    // POST /tasks/{task}/comments — add a comment (unchanged)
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

    /**
     * GET /comments — sidebar "Comments" entry point.
     * Team Lead sees the intern list (Step 1); Intern skips straight to
     * their own thread view, since there's nothing to choose between.
     */
    public function nav(Request $request): View|RedirectResponse
    {
        if ($request->user()->isIntern()) {
            return redirect()->route('comments.mine');
        }

        $interns = $this->comments->getInternsWithCommentSummary(
            search: $request->string('search')->toString() ?: null,
        );

        return view('comments.interns', compact('interns'));
    }

    /**
     * GET /comments/{intern} — Team Lead Step 2: one intern's comment
     * threads across all their commented tasks, grouped by task.
     */
    public function showForIntern(InternProfile $intern): View
    {
        $this->authorize('view', $intern); // existing InternPolicy@view, Team Lead only

        $tasks = $this->comments->getCommentedTasksForIntern($intern->user_id);

        return view('comments.thread', [
            'tasks'        => $tasks,
            'internName'   => $intern->user->name,
            'backRoute'    => route('comments.index'),
        ]);
    }

    /**
     * GET /comments/mine — Intern's own grouped thread view, no intern
     * list step since it's always just their own tasks.
     */
    public function myComments(Request $request): View
    {
        abort_unless($request->user()->isIntern(), 403);

        $tasks = $this->comments->getCommentedTasksForIntern($request->user()->id);

        return view('comments.thread', [
            'tasks'      => $tasks,
            'internName' => null, // null signals "My Comments" heading instead of an intern's name
            'backRoute'  => null, // no back link — this IS the top-level page for an intern
        ]);
    }
}