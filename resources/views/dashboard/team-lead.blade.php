{{-- Team Lead dashboard — card grid matches mockup order: interns, tasks, then per-status, then overdue --}}
@extends('layouts.app')

@section('title', 'Dashboard — InternTrack')

@section('content')
    <h4 class="mb-3">Welcome, {{ $user->name }}</h4>

    <div class="row g-3">
        {{-- Total Interns --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Interns</div>
                    <div class="fs-3 fw-bold">{{ $metrics['total_interns'] }}</div>
                </div>
            </div>
        </div>

        {{-- Total Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Tasks</div>
                    <div class="fs-3 fw-bold">{{ $metrics['total_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Pending Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pending Tasks</div>
                    <div class="fs-3 fw-bold text-secondary">{{ $metrics['pending_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Submitted Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Submitted Tasks</div>
                    <div class="fs-3 fw-bold text-info">{{ $metrics['submitted_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Approved Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Approved Tasks</div>
                    <div class="fs-3 fw-bold text-success">{{ $metrics['approved_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Rejected Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Rejected Tasks</div>
                    <div class="fs-3 fw-bold text-danger">{{ $metrics['rejected_tasks'] }}</div>
                </div>
            </div>
        </div>

        {{-- Overdue Tasks --}}
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 {{ $metrics['overdue_tasks'] > 0 ? 'border-danger' : '' }}">
                <div class="card-body">
                    <div class="text-muted small">Overdue Tasks</div>
                    <div class="fs-3 fw-bold text-danger">{{ $metrics['overdue_tasks'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">View All Tasks</a>
        <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary btn-sm">Manage Interns</a>
    </div>
@endsection