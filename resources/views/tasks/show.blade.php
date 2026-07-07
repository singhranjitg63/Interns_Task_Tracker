{{-- Task detail screen: info + status + attachment + (comments/review render in later modules) --}}
@extends('layouts.app')

@section('title', $task->title . ' — InternTrack')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $task->title }}</h4>
    @if ($task->isEditable())
    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary">Edit</a>
    @endif
    {{-- add this near the Edit button, only visible when task is awaiting review --}}
    @if ($task->isSubmitted())
    <a href="{{ route('tasks.review', $task) }}" class="btn btn-info">Review Submission</a>
    @endif
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{{ $task->description }}</dd>

            <dt class="col-sm-3">Assigned Intern</dt>
            <dd class="col-sm-9">{{ $task->assignedIntern->name }}</dd>

            <dt class="col-sm-3">Priority</dt>
            <dd class="col-sm-9">
                <span class="badge {{ match($task->priority) {
                        'high' => 'bg-danger', 'medium' => 'bg-warning text-dark', default => 'bg-secondary',
                    } }}">{{ ucfirst($task->priority) }}</span>
            </dd>

            <dt class="col-sm-3">Deadline</dt>
            <dd class="col-sm-9">
                {{ $task->deadline->format('d M Y') }}
                @if ($task->isOverdue())
                <span class="badge bg-danger ms-1">Overdue</span>
                @endif
            </dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                <span class="badge {{ match($task->status) {
                        'approved' => 'bg-success', 'rejected' => 'bg-danger',
                        'submitted' => 'bg-info text-dark', 'in_progress' => 'bg-warning text-dark',
                        default => 'bg-secondary',
                    } }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
            </dd>

            <dt class="col-sm-3">Created By</dt>
            <dd class="col-sm-9">{{ $task->creator->name }}</dd>

            @if ($task->attachment_path)
            <dt class="col-sm-3">Attachment</dt>
            <dd class="col-sm-9">
                <a href="{{ Storage::url($task->attachment_path) }}" target="_blank">Download / View file</a>
            </dd>
            @endif
        </dl>
    </div>
</div>

{{-- Placeholder — submission details, review decision, and comments
         are wired up in Module 4 (Intern Panel) / Module 5 (Review) / Module 6 (Comments) --}}

         @include('comments._section', ['task' => $task])
<a href="{{ route('tasks.index') }}" class="btn btn-link ps-0">&larr; Back to task list</a>
@endsection