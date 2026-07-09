{{-- Read-only intern profile view --}}
@extends('layouts.app')

@section('title', 'Intern Profile — InternTrack')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Intern Profile</h4>
        <a href="{{ route('interns.edit', $intern) }}" class="btn btn-outline-primary">Edit</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-4">
    <x-user-avatar :user="$intern->user" :size="100" :show-name="false" />
</div>
            <dl class="row mb-0">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $intern->user->name }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $intern->user->email }}</dd>

                <dt class="col-sm-3">Phone</dt>
                <dd class="col-sm-9">{{ $intern->phone }}</dd>

                <dt class="col-sm-3">Joining Date</dt>
                <dd class="col-sm-9">{{ $intern->joining_date->format('d M Y') }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge {{ $intern->isActive() ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($intern->status) }}
                    </span>
                </dd>
            </dl>
        </div>
    </div>

    <a href="{{ route('interns.index') }}" class="btn btn-link mt-3 ps-0">&larr; Back to list</a>
@endsection