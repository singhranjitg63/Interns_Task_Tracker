{{-- Task list with status/priority/intern/deadline filters --}}
@extends('layouts.app')

@section('title', 'Tasks — InternTrack')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Tasks</h4>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Create Task</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter bar: status, priority, intern, deadline (overdue/upcoming) --}}
    <form method="GET" action="{{ route('tasks.index') }}" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="priority" class="form-select">
                <option value="">All Priorities</option>
                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                @endforeach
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
            <select name="deadline" class="form-select">
                <option value="">Any Deadline</option>
                <option value="overdue" @selected(request('deadline') === 'overdue')>Overdue</option>
                <option value="upcoming" @selected(request('deadline') === 'upcoming')>Upcoming (7 days)</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-secondary flex-fill">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-danger">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Assigned Intern</th>
                        <th>Priority</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="{{ $task->isOverdue() ? 'table-danger' : '' }}">
                            <td>
                                <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">{{ $task->title }}</a>
                            </td>
                            <td>{{ $task->assignedIntern->name }}</td>
                            <td>
                                <span class="badge {{ match($task->priority) {
                                    'high' => 'bg-danger', 'medium' => 'bg-warning text-dark', default => 'bg-secondary',
                                } }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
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
                                } }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @if ($task->isEditable())
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this task?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No tasks found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $tasks->links('pagination::bootstrap-5') }}</div>
@endsection