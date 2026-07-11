{{-- Submission History — Team Lead sees all, Intern sees only their own --}}
@extends('layouts.app')

@section('title', 'Submission History — InternTrack')

@section('content')
<h4 class="mb-3">Submission History</h4>

{{-- Filter bar: status for everyone, intern dropdown for Team Lead only --}}
<form method="GET" action="{{ route('task-submissions.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Statuses</option>
            <option value="pending" @selected(request('status')==='pending' )>Pending Review</option>
            <option value="approved" @selected(request('status')==='approved' )>Approved</option>
            <option value="rejected" @selected(request('status')==='rejected' )>Rejected</option>
        </select>
    </div>

    @if ($user->isTeamLead())
    <div class="col-md-3">
        <select name="intern_id" class="form-select">
            <option value="">All Interns</option>
            @foreach ($interns as $intern)
            <option value="{{ $intern->user_id }}" @selected((int) request('intern_id')===$intern->user_id)>
                {{ $intern->user->name }}
            </option>
            @endforeach
        </select>
    </div>
    @endif

    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="{{ route('task-submissions.index') }}" class="btn btn-outline-danger w-100">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Task</th>
                    @if ($user->isTeamLead())
                    <th>Intern</th>
                    @endif
                    <th>Submitted Date</th>
                    <th>Status</th>
                    <th>Reviewed By</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                <tr>
                    <td>{{ $submission->task?->title ?? 'Task deleted' }}</td>
                    <td>{{ $submission->intern?->name ?? $submission->task?->assignedIntern?->name ?? '—' }}</td>
                    <td>{{ $submission->submitted_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $submission->note }}</td>
                    <td>
                        @if ($submission->review)
                        <span class="badge {{ $submission->review->isApproved() ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($submission->review->decision) }}
                        </span>
                        @else
                        <span class="badge bg-secondary">Awaiting Review</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('task-submissions.download', $submission) }}" class="btn btn-sm btn-outline-secondary">Download</a>
                        @if ($submission->task)
                        <a href="{{ route('tasks.show', $submission->task) }}" class="btn btn-sm btn-outline-secondary">View Task</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No submissions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $submissions->links('pagination::bootstrap-5') }}</div>
@endsection