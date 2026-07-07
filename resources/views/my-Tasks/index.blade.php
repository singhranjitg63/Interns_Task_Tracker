{{-- Intern's own task list — §3.4 --}}
@extends('layouts.app')

@section('title', 'My Tasks — InternTrack')

@section('content')
    <h4 class="mb-3">My Tasks</h4>

    {{-- Simple status filter --}}
    <form method="GET" action="{{ route('my-tasks.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="{{ $task->isOverdue() ? 'table-danger' : '' }}">
                            <td>
                                <a href="{{ route('my-tasks.show', $task) }}" class="text-decoration-none">{{ $task->title }}</a>
                            </td>
                            <td>
                                <span class="badge {{ match($task->priority) {
                                    'high' => 'bg-danger', 'medium' => 'bg-warning text-dark', default => 'bg-secondary',
                                } }}">{{ ucfirst($task->priority) }}</span>
                            </td>
                            <td>
                                {{ $task->deadline->format('d M Y') }}
                                @if ($task->isOverdue())
                                    <span class="badge bg-danger ms-1">Overdue</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ match($task->status) {
                                    'approved' => 'bg-success', 'rejected' => 'bg-danger',
                                    'submitted' => 'bg-info text-dark', 'in_progress' => 'bg-warning text-dark',
                                    default => 'bg-secondary',
                                } }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('my-tasks.show', $task) }}" class="btn btn-sm btn-outline-secondary">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No tasks assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $tasks->links() }}</div>
@endsection