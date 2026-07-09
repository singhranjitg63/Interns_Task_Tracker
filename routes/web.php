<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\InternTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReviewController;
use App\Http\Controllers\TaskSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest routes — login only
|--------------------------------------------------------------------------
*/
Route::middleware('guest')
    ->controller(AuthController::class)
    ->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.submit');
    });

/*
|--------------------------------------------------------------------------
| Authenticated routes — any logged-in user, Team Lead or Intern
|--------------------------------------------------------------------------
| Each controller/repository scopes its own data by role — no route-level
| role restriction needed here.
*/
Route::middleware('auth')->group(function () {

    // Logout
    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
    });

    // Dashboard (role-branches inside DashboardController)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile — always acts on the logged-in user only
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Submission History + individual submission view/download (TaskSubmissionPolicy enforces ownership)
    Route::get('submissions', [TaskSubmissionController::class, 'index'])->name('task-submissions.index');
    Route::get('submissions/{submission}', [TaskSubmissionController::class, 'show'])->name('task-submissions.show');
    Route::get('submissions/{submission}/download', [TaskSubmissionController::class, 'download'])->name('task-submissions.download');

    // Review History — Team Lead sees all, Intern sees only their own (scoped in ReviewRepository)
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');

    // Comments — TaskPolicy@comment enforces intern-owns-task / team-lead-manages-any
    Route::get('tasks/{task}/comments', [TaskCommentController::class, 'index'])->name('tasks.comments.index');
    Route::post('tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('tasks.comments.store');
});


// Comments nav pages — both roles; controller branches by role internally.
Route::middleware(['auth'])->group(function () {
    Route::get('comments', [TaskCommentController::class, 'nav'])->name('comments.index');
    Route::get('comments/mine', [TaskCommentController::class, 'myComments'])->name('comments.mine');
    Route::get('comments/{intern}', [TaskCommentController::class, 'showForIntern'])->name('comments.intern');
});
/*
|--------------------------------------------------------------------------
| Team Lead only
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:team_lead'])->group(function () {

    // Intern management (doc §3.2)
    Route::resource('interns', InternController::class)
        ->parameters(['interns' => 'intern']);
    Route::patch('interns/{intern}/toggle-status', [InternController::class, 'toggleStatus'])
        ->name('interns.toggle-status');

    // Task management (doc §3.3)
    Route::resource('tasks', TaskController::class);

    // Review action (doc §3.5) — FIXED: was previously unprotected
    Route::get('tasks/{task}/review', [TaskReviewController::class, 'create'])->name('tasks.review');
    Route::post('tasks/{task}/review', [TaskReviewController::class, 'store'])->name('tasks.review.store');
    // Review History — Team Lead only, per explicit access requirement
    Route::get('reviews', [TaskReviewController::class, 'index'])->name('reviews.index');

    // Reports (Module 9) — FIXED: was previously unprotected
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

/*
|--------------------------------------------------------------------------
| Intern only
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:intern'])->group(function () {
    Route::get('my-tasks', [InternTaskController::class, 'index'])->name('my-tasks.index');
    Route::get('my-tasks/{task}', [InternTaskController::class, 'show'])->name('my-tasks.show');
    Route::patch('my-tasks/{task}/start', [InternTaskController::class, 'start'])->name('my-tasks.start');
    Route::post('my-tasks/{task}/submissions', [TaskSubmissionController::class, 'store'])->name('task-submissions.store');
    });
    