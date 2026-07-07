<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InternProfile;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * ReportController
 * Team-Lead-only summary reports (Module 9): counts by status,
 * by priority, and a per-intern status breakdown table.
 */
class ReportController extends Controller
{
    /**
     * GET /reports
     * Builds three small datasets and hands them to one view.
     */
    public function index(): View
    {
        return view('reports.index', [
            'statusCounts'   => $this->countsByStatus(),
            'priorityCounts' => $this->countsByPriority(),
            'internReport'   => $this->countsByIntern(),
        ]);
    }

    /**
     * Task count for each status value, e.g. ['pending' => 4, 'approved' => 10, ...]
     * Missing statuses default to 0 so the view can loop a fixed list of labels.
     */
    private function countsByStatus(): array
    {
        $raw = Task::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status'); // ['pending' => 4, 'approved' => 10, ...]

        return [
            'pending'     => $raw['pending'] ?? 0,
            'in_progress' => $raw['in_progress'] ?? 0,
            'submitted'   => $raw['submitted'] ?? 0,
            'approved'    => $raw['approved'] ?? 0,
            'rejected'    => $raw['rejected'] ?? 0,
        ];
    }

    /**
     * Task count for each priority value, e.g. ['low' => 3, 'medium' => 6, 'high' => 2]
     */
    private function countsByPriority(): array
    {
        $raw = Task::query()
            ->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->pluck('total', 'priority');

        return [
            'low'    => $raw['low'] ?? 0,
            'medium' => $raw['medium'] ?? 0,
            'high'   => $raw['high'] ?? 0,
        ];
    }

    /**
     * One row per intern: name + count of tasks in each status + a total.
     * Built from InternProfile (not Task) so interns with zero tasks still show up.
     */
    private function countsByIntern(): array
    {
        $interns = InternProfile::with('user')->get();

        return $interns->map(function (InternProfile $intern) {
            // Count this intern's tasks grouped by status in one query
            $counts = Task::query()
                ->where('assigned_intern_id', $intern->user_id)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'name'        => $intern->user->name,
                'pending'     => $counts['pending'] ?? 0,
                'in_progress' => $counts['in_progress'] ?? 0,
                'submitted'   => $counts['submitted'] ?? 0,
                'approved'    => $counts['approved'] ?? 0,
                'rejected'    => $counts['rejected'] ?? 0,
                'total'       => $counts->sum(),
            ];
        })->all();
    }
}