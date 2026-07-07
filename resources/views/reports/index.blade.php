{{-- Team Lead reports — status summary, priority summary, per-intern breakdown --}}
@extends('layouts.app')

@section('title', 'Reports — InternTrack')

@section('content')
    <h4 class="mb-3">Reports</h4>

    {{-- Section 1: counts by status --}}
    <h6 class="text-muted mb-2">Tasks by Status</h6>
    <div class="row g-3 mb-4">
        @foreach ([
            'pending' => ['Pending', 'bg-secondary'],
            'in_progress' => ['In Progress', 'bg-warning text-dark'],
            'submitted' => ['Submitted', 'bg-info text-dark'],
            'approved' => ['Approved', 'bg-success'],
            'rejected' => ['Rejected', 'bg-danger'],
        ] as $key => [$label, $badgeClass])
            <div class="col-md-2 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <span class="badge {{ $badgeClass }} mb-2">{{ $label }}</span>
                        <div class="fs-4 fw-bold">{{ $statusCounts[$key] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Section 2: counts by priority --}}
    <h6 class="text-muted mb-2">Tasks by Priority</h6>
    <div class="row g-3 mb-4">
        @foreach ([
            'low' => ['Low', 'bg-secondary'],
            'medium' => ['Medium', 'bg-warning text-dark'],
            'high' => ['High', 'bg-danger'],
        ] as $key => [$label, $badgeClass])
            <div class="col-md-2 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <span class="badge {{ $badgeClass }} mb-2">{{ $label }}</span>
                        <div class="fs-4 fw-bold">{{ $priorityCounts[$key] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Section 3: per-intern status breakdown --}}
    <h6 class="text-muted mb-2">Tasks by Intern</h6>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Intern</th>
                        <th class="text-center">Pending</th>
                        <th class="text-center">In Progress</th>
                        <th class="text-center">Submitted</th>
                        <th class="text-center">Approved</th>
                        <th class="text-center">Rejected</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($internReport as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td class="text-center">{{ $row['pending'] }}</td>
                            <td class="text-center">{{ $row['in_progress'] }}</td>
                            <td class="text-center">{{ $row['submitted'] }}</td>
                            <td class="text-center">{{ $row['approved'] }}</td>
                            <td class="text-center">{{ $row['rejected'] }}</td>
                            <td class="text-center fw-bold">{{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No interns yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection