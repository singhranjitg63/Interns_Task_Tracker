{{-- Intern list: search + status filter + paginated table --}}
@extends('layouts.app')

@section('title', 'Interns — InternTrack')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Interns</h4>
        <a href="{{ route('interns.create') }}" class="btn btn-primary">+ Add Intern</a>
    </div>

    {{-- Flash message from store/update/destroy/toggleStatus --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search + status filter form, GET so it's bookmarkable/shareable --}}
    <form method="GET" action="{{ route('interns.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Search by name, email, or phone">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($interns as $intern)
                        <tr>
                            <td><x-user-avatar :user="$intern->user" /></td>
                            <td>{{ $intern->user->email }}</td>
                            <td>{{ $intern->phone }}</td>
                            <td>{{ $intern->joining_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $intern->isActive() ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($intern->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('interns.show', $intern) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('interns.edit', $intern) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('interns.toggle-status', $intern) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-warning">
                                        {{ $intern->isActive() ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No interns found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $interns->links('pagination::bootstrap-5') }}
    </div>
@endsection