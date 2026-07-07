<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternTaskController;
use App\Http\Controllers\TaskSubmissionController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReviewController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;



// dashboard route (placeholder controller/view until Module 7)
Route::middleware('auth')
    ->controller(DashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('dashboard');
    });

// login route
Route::middleware('guest')
    ->controller(AuthController::class)
    ->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.submit');
    });

// logout route
Route::middleware('auth')
    ->controller(AuthController::class)
    ->group(function () {
        Route::post('/logout', 'logout')->name('logout');
    });



// Intern management — Team Lead only (doc §3.2)
Route::middleware(['auth', 'role:team_lead'])->group(function () {
    Route::resource('interns', InternController::class)
        ->parameters(['interns' => 'intern']); // binds {intern} to InternProfile, matching the controller's type-hints

    Route::patch('interns/{intern}/toggle-status', [InternController::class, 'toggleStatus'])
        ->name('interns.toggle-status');
});



// Task management — Team Lead only (doc §3.3)
Route::middleware(['auth', 'role:team_lead'])->group(function () {
    Route::resource('tasks', TaskController::class);
});


// Intern Task Panel — Intern only (doc §3.4)
Route::middleware(['auth', 'role:intern'])->group(function () {
    Route::get('my-tasks', [InternTaskController::class, 'index'])->name('my-tasks.index');
    Route::get('my-tasks/{task}', [InternTaskController::class, 'show'])->name('my-tasks.show');
    Route::patch('my-tasks/{task}/start', [InternTaskController::class, 'start'])->name('my-tasks.start');
    Route::post('my-tasks/{task}/submissions', [TaskSubmissionController::class, 'store'])->name('task-submissions.store');
});

// Submission view/download — reachable by both roles; TaskSubmissionPolicy enforces ownership
Route::middleware(['auth'])->group(function () {
    Route::get('submissions/{submission}', [TaskSubmissionController::class, 'show'])->name('task-submissions.show');
    Route::get('submissions/{submission}/download', [TaskSubmissionController::class, 'download'])->name('task-submissions.download');
});



Route::get('tasks/{task}/review', [TaskReviewController::class, 'create'])->name('tasks.review');
Route::post('tasks/{task}/review', [TaskReviewController::class, 'store'])->name('tasks.review.store');




Route::middleware('auth')->group(function () {
    Route::get('tasks/{task}/comments', [TaskCommentController::class, 'index'])->name('tasks.comments.index');
    Route::post('tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('tasks.comments.store');
    Route::get('submissions', [TaskSubmissionController::class, 'index'])->name('task-submissions.index');
});



// Profile — any logged-in user (Team Lead or Intern), always acting on themselves
Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});


Route::get('reports', [ReportController::class, 'index'])->name('reports.index');



// Review History — both roles, scoped inside the repository/controller
Route::middleware('auth')->group(function () {
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
});

