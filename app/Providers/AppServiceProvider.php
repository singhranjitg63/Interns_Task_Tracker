<?php

namespace App\Providers;

use App\Models\InternProfile;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\TaskReview;
use App\Policies\InternPolicy;
use App\Policies\TaskPolicy;
use App\Policies\TaskReviewPolicy;
use App\Policies\TaskSubmissionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(InternProfile::class, InternPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(TaskSubmission::class, TaskSubmissionPolicy::class); // added for Module 4
        Gate::policy(TaskReview::class, TaskReviewPolicy::class);
    }
}