{{-- Intern dashboard — card grid matches mockup order: total, pending, in progress, submitted, rejected, approved, upcoming --}}
@extends('layouts.app')

@section('title', 'Dashboard — InternTrack')

@section('content')
    <h4 class="mb-3">Welcome, {{ $user->name }}</h4>

    <div class="row g-3">
        {{-- My Total Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">My Total Tasks</div>
                    <div class="fs-3 fw-bold">{{ $metrics['total_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Pending --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pending</div>
                    <div class="fs-3 fw-bold text-secondary">{{ $metrics['pending_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- In Progress --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">In Progress</div>
                    <div class="fs-3 fw-bold text-warning">{{ $metrics['in_progress_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Submitted --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Submitted</div>
                    <div class="fs-3 fw-bold text-info">{{ $metrics['submitted_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Rejected --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Rejected</div>
                    <div class="fs-3 fw-bold text-danger">{{ $metrics['rejected_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Approved --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Approved</div>
                    <div class="fs-3 fw-bold text-success">{{ $metrics['approved_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Upcoming Deadlines --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Upcoming Deadlines</div>
                    <div class="fs-3 fw-bold text-primary">{{ $metrics['upcoming_deadlines'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('my-tasks.index') }}" class="btn btn-outline-secondary btn-sm">View My Tasks</a>
    </div>
@endsection