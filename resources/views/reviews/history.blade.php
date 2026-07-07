{{-- Review History — Team Lead sees all reviews, Intern sees only reviews on their own tasks --}}
@extends('layouts.app')

@section('title', 'Review History — InternTrack')

@section('content')
    <h4 class="mb-3">Review History</h4>

    {{-- Filter bar: decision + date range for everyone, intern dropdown for Team Lead only --}}
    <form method="GET" action="{{ route('reviews.index') }}" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="decision" class="form-select">
                <option value="">All Decisions</option>
                <option value="approved" @selected(request('decision') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('decision') === 'rejected')>Rejected</option>
            </select>
        </div>

        @if ($user->isTeamLead())
            <div class="col-md-3">
                <select name="intern_id" class="form-select">
                    <option value="">All Interns</option>
                    @foreach ($interns as $intern)
                        <option value="{{ $intern->user_id }}" @selected((int) request('intern_id') === $intern->user_id)>
                            {{ $intern->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="col-md-2">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" placeholder="From">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" placeholder="To">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
        </div>
        <div class="col-md-1">
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-danger w-100">Reset</a>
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
                        <th>Decision</th>
                        <th>Review Comment</th>
                        <th>Rejection Reason</th>
                        <th>Reviewed By</th>
                        <th>Reviewed Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ $review->task->title }}</td>
                            @if ($user->isTeamLead())
                                <td>{{ $review->task->assignedIntern->name }}</td>
                            @endif
                            <td>
                                @if ($review->isApproved())
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $review->review_comment ?? '—' }}</td>
                            <td class="text-danger small">{{ $review->rejection_reason ?? '—' }}</td>
                            <td>{{ $review->reviewer->name }}</td>
                            <td>{{ $review->reviewed_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end">
                                <a href="{{ route($user->isTeamLead() ? 'tasks.show' : 'my-tasks.show', $review->task) }}"
                                   class="btn btn-sm btn-outline-secondary">View Task</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $user->isTeamLead() ? 8 : 7 }}" class="text-center text-muted py-4">
                                No reviews found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reviews->links() }}</div>
@endsection