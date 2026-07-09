<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ReviewTaskRequest;
use App\Models\Task;
use App\Repositories\ReviewRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\InternProfile;
use App\Models\TaskReview;
use Illuminate\Http\Request;

class TaskReviewController extends Controller
{
    public function __construct(protected ReviewRepository $reviews)
    {
    }

    // GET /reviews — Team-Lead-only Review History page (authorize via a dedicated policy check below)
public function index(Request $request): View
{
    $this->authorize('viewAny', TaskReview::class);

    $reviews = $this->reviews->getReviewHistory($request->user(), [
        'decision'   => $request->string('decision')->toString() ?: null,
        'intern_id'  => $request->integer('intern_id') ?: null,
        'from'       => $request->string('from')->toString() ?: null,
        'to'         => $request->string('to')->toString() ?: null,
    ]);

    $interns = InternProfile::active()->with('user')->get(); // for the Team Lead's intern filter dropdown

    return view('reviews.history', compact('reviews', 'interns'));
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