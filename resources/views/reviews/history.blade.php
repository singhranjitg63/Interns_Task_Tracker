{{-- Review History — Team Lead only. Table style matches tasks/index and submissions list pages. --}}
@extends('layouts.app')

@section('title', 'Review History — InternTrack')

@section('content')
    <h4 class="mb-3">Review History</h4>

    {{-- Filters: decision, intern, date range --}}
    <form method="GET" action="{{ route('reviews.index') }}" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="decision" class="form-select">
                <option value="">All Decisions</option>
                <option value="approved" @selected(request('decision') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('decision') === 'rejected')>Rejected</option>
            </select>
        </div>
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
        <div class="col-md-2">
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="From">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="To">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-secondary flex-fill">Filter</button>
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-danger">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Task</th>
                        <th>Intern</th>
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
                            <td>{{ $review->task->assignedIntern->name }}</td>
                            <td>
                                <span class="badge {{ $review->isApproved() ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($review->decision) }}
                                </span>
                            </td>
                            <td>{{ $review->review_comment ?: '—' }}</td>
                            <td class="text-danger">{{ $review->rejection_reason ?: '—' }}</td>
                            <td>{{ $review->reviewer->name }}</td>
                            <td>{{ $review->reviewed_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end">
                                <a href="{{ route('tasks.show', $review->task) }}" class="btn btn-sm btn-outline-secondary">View Task</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No reviews found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reviews->links() }}</div>
@endsection