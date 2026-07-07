{{-- Intern task detail — action buttons per mockup, driven by Task state helpers --}}
@extends('layouts.app')

@section('title', $task->title . ' — InternTrack')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ $task->title }}</h4>
        <span class="badge {{ match($task->status) {
            'approved' => 'bg-success', 'rejected' => 'bg-danger',
            'submitted' => 'bg-info text-dark', 'in_progress' => 'bg-warning text-dark',
            default => 'bg-secondary',
        } }} fs-6">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $task->description }}</dd>

                <dt class="col-sm-3">Priority</dt>
                <dd class="col-sm-9">{{ ucfirst($task->priority) }}</dd>

                <dt class="col-sm-3">Deadline</dt>
                <dd class="col-sm-9">
                    {{ $task->deadline->format('d M Y') }}
                    @if ($task->isOverdue())
                        <span class="badge bg-danger ms-1">Overdue</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Assigned By</dt>
                <dd class="col-sm-9">{{ $task->creator->name }}</dd>

                @if ($task->attachment_path)
                    <dt class="col-sm-3">Reference File</dt>
                    <dd class="col-sm-9"><a href="{{ Storage::url($task->attachment_path) }}" target="_blank">Download / View</a></dd>
                @endif
            </dl>
        </div>
    </div>

    {{-- ==================== ACTION AREA — mirrors the mockup ==================== --}}

    {{-- 1) Pending → show "Start Task" button --}}
    @if ($task->isPending())
        <form action="{{ route('my-tasks.start', $task) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-primary">Start Task</button>
        </form>
    @endif

    {{-- 2) In Progress → show submission form (first-time submission) --}}
    @if ($task->isInProgress())
        @include('my-tasks._submission-form', ['task' => $task])
    @endif

    {{-- 3) Rejected → show rejection reason + resubmission form, enabled by isSubmittable() --}}
    @if ($task->isRejected())
        <div class="alert alert-danger">
            <strong>Rejected:</strong>
            {{ $task->latestReview?->rejection_reason ?? 'See feedback from your Team Lead.' }}
        </div>
        @if ($task->isSubmittable())
            @include('my-tasks._submission-form', ['task' => $task, 'isResubmit' => true])
        @endif
    @endif

    {{-- 4) Submitted → read-only "awaiting review" state --}}
    @if ($task->isSubmitted())
        <div class="alert alert-info mb-0">Submitted on {{ $task->latestSubmission?->submitted_at->format('d M Y, h:i A') }} — awaiting Team Lead review.</div>
    @endif

    {{-- 5) Approved → read-only, no submission actions per §3.5 --}}
    @if ($task->isApproved())
        <div class="alert alert-success mb-0">This task has been approved. No further action needed.</div>
    @endif

    {{-- Submission history --}}
    @if ($task->submissions->isNotEmpty())
        <h6 class="mt-4">Submission History</h6>
        <ul class="list-group">
            @foreach ($task->submissions->sortByDesc('submitted_at') as $submission)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $submission->submitted_at->format('d M Y, h:i A') }} — {{ $submission->file_name }}</span>
                    <a href="{{ route('task-submissions.download', $submission) }}" class="btn btn-sm btn-outline-secondary">Download</a>
                </li>
            @endforeach
        </ul>
    @endif

    @include('comments._section', ['task' => $task])
    <a href="{{ route('my-tasks.index') }}" class="btn btn-link ps-0 mt-3">&larr; Back to My Tasks</a>
@endsection