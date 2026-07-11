{{-- Team Lead Step 1: pick an intern to see their comment threads --}}
@extends('layouts.app')

@section('title', 'Comments — InternTrack')

@section('content')
    <h4 class="mb-3">Comments</h4>

    <form method="GET" action="{{ route('comments.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search interns by name or email">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Search</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Active Tasks</th>
                        <th>Last Comment</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($interns as $intern)
                        <tr>
                            <td>
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="width:36px;height:36px;">
                                    {{ strtoupper(substr($intern->user->name, 0, 1)) }}
                                </div>
                            </td>
                            <td>{{ $intern->user->name }}</td>
                            <td><span class="badge bg-secondary">{{ $intern->active_task_count }}</span></td>
                            <td>{{ $intern->last_comment_at?->diffForHumans() ?? 'No comments yet' }}</td>
                            <td class="text-end">
                                <a href="{{ route('comments.intern', $intern) }}" class="btn btn-sm btn-outline-secondary">
                                    View Discussion
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No interns found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $interns->links('pagination::bootstrap-5') }}</div>
@endsection