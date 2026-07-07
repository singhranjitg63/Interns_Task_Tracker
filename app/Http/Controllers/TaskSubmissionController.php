<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskSubmissionRequest;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Repositories\TaskSubmissionRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response as HttpResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\InternProfile;

/**
 * TaskSubmissionController
 * §3.4/§3.5: intern submits/resubmits work; Team Lead (and the owning
 * intern) can view and download it later during review.
 */
class TaskSubmissionController extends Controller
{
    public function __construct(protected TaskSubmissionRepository $submissions)
    {
    }
/**
 * GET /submissions — Submission History list, scoped by role inside
 * the repository. No extra policy needed: the query itself never
 * returns another intern's rows to an intern.
 */
public function index(Request $request): View
{
    $user = $request->user();

    $submissions = $this->submissions->getSubmissionHistory($user, [
        'status'    => $request->string('status')->toString() ?: null,
        'intern_id' => $request->integer('intern_id') ?: null,
    ]);

    // Only Team Lead needs the intern filter dropdown populated
    $interns = $user->isTeamLead()
        ? InternProfile::with('user')->get()
        : collect();

    return view('submissions.history', compact('submissions', 'interns', 'user'));
}
    /**
     * POST /my-tasks/{task}/submissions
     * §3.4: submit completed task with note + file.
     * §3.4: "Resubmit work if task is rejected" — same action, allowed
     * again because Task::isSubmittable() includes the rejected state.
     */
    public function store(StoreTaskSubmissionRequest $request, Task $task): RedirectResponse
    {
        $this->submissions->create(
            $task,
            $request->user()->id,
            $request->validated(),
            $request->file('file'),
        );

        return redirect()
            ->route('my-tasks.show', $task)
            ->with('success', 'Work submitted for review.');
    }

    /**
     * GET /submissions/{submission}
     * Submission detail — shown to the owning intern or any Team Lead.
     */
    public function show(TaskSubmission $submission): View
    {
        $this->authorize('view', $submission);

        return view('submissions.show', [
            'submission' => $submission->load(['task', 'intern', 'review']),
        ]);
    }

    /**
     * GET /submissions/{submission}/download
     * Streams the private file to an authorized viewer only.
     */
    public function download(TaskSubmission $submission): StreamedResponse
    {
        $this->authorize('view', $submission);

        abort_unless(Storage::disk('local')->exists($submission->file_path), 404);

        return Storage::disk('local')->download($submission->file_path, $submission->file_name);
    }
}