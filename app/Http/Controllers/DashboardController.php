<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InternProfile;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Branch by role — each role gets its own metrics + view (§3.7)
    public function index(Request $request): View
    {
        $user = $request->user();

        return $user->isTeamLead()
            ? $this->teamLeadDashboard($user)
            : $this->internDashboard($user);
    }

    // Team Lead metrics: interns, tasks, per-status counts, overdue (§3.7 table)
    private function teamLeadDashboard($user): View
    {
        $metrics = [
            'total_interns'    => InternProfile::count(),                          // all interns, active or not
            'total_tasks'      => Task::count(),                                   // all tasks in system
            'pending_tasks'    => Task::byStatus(Task::STATUS_PENDING)->count(),
            'submitted_tasks'  => Task::byStatus(Task::STATUS_SUBMITTED)->count(),
            'approved_tasks'   => Task::byStatus(Task::STATUS_APPROVED)->count(),
            'rejected_tasks'   => Task::byStatus(Task::STATUS_REJECTED)->count(),
            'overdue_tasks'    => Task::overdue()->count(),                        // Task::scopeOverdue()
        ];

        return view('dashboard.team-lead', ['user' => $user, 'metrics' => $metrics]);
    }

    // Intern metrics: my task counts per status + upcoming deadlines (§3.7 table)
    private function internDashboard($user): View
    {
        $myTasks = Task::forIntern($user->id); // base query, cloned per metric below

        $metrics = [
            'total_tasks'       => (clone $myTasks)->count(),
            'pending_tasks'     => (clone $myTasks)->byStatus(Task::STATUS_PENDING)->count(),
            'in_progress_tasks' => (clone $myTasks)->byStatus(Task::STATUS_IN_PROGRESS)->count(),
            'submitted_tasks'   => (clone $myTasks)->byStatus(Task::STATUS_SUBMITTED)->count(),
            'rejected_tasks'    => (clone $myTasks)->byStatus(Task::STATUS_REJECTED)->count(),
            'approved_tasks'    => (clone $myTasks)->byStatus(Task::STATUS_APPROVED)->count(),
            'upcoming_deadlines'=> (clone $myTasks)->upcomingDeadline()->count(), // Task::scopeUpcomingDeadline()
        ];

        return view('dashboard.intern', ['user' => $user, 'metrics' => $metrics]);
    }
}