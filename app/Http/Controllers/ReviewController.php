<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InternProfile;
use App\Repositories\ReviewRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ReviewController
 * Browsing-only controller for Review History (separate from
 * TaskReviewController, which handles the actual approve/reject action).
 */
class ReviewController extends Controller
{
    public function __construct(protected ReviewRepository $reviews)
    {
    }

    // GET /reviews — Review History, scoped by role inside the repository
    public function index(Request $request): View
    {
        $user = $request->user();

        $reviews = $this->reviews->getReviewHistory($user, [
            'decision'  => $request->string('decision')->toString() ?: null,
            'intern_id' => $request->integer('intern_id') ?: null,
            'date_from' => $request->string('date_from')->toString() ?: null,
            'date_to'   => $request->string('date_to')->toString() ?: null,
        ]);

        // Only Team Lead needs the intern filter dropdown populated
        $interns = $user->isTeamLead()
            ? InternProfile::with('user')->get()
            : collect();

        return view('reviews.history', compact('reviews', 'interns', 'user'));
    }
}