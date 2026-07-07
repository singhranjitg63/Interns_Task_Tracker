{{-- Profile Details — read-only view of both users + intern_profiles data --}}
@extends('layouts.app')

@section('title', 'My Profile — InternTrack')

@section('content')
    <h4 class="mb-3">My Profile</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    {{-- Profile photo, or initials avatar fallback --}}
                    @if ($profile->profilePhotoUrl())
                        <img src="{{ $profile->profilePhotoUrl() }}" alt="Profile photo"
                             class="rounded-circle object-fit-cover" style="width:120px;height:120px;">
                    @else
                        <div class="rounded-circle bg-secondary-subtle d-inline-flex align-items-center justify-content-center fs-2 fw-bold"
                             style="width:120px;height:120px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Name</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4">Phone Number</dt>
                        <dd class="col-sm-8">{{ $profile->phone ?? '—' }}</dd>

                        <dt class="col-sm-4">Joining Date</dt>
                        <dd class="col-sm-8">{{ $profile->joining_date->format('d M Y') }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $profile->isActive() ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($profile->status) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Role</dt>
                        {{-- Role name via helper methods, never the raw role_id --}}
                        <dd class="col-sm-8">{{ $user->isTeamLead() ? 'Team Lead' : 'Intern' }}</dd>

                        <dt class="col-sm-4">Created Date</dt>
                        <dd class="col-sm-8">{{ $user->created_at->format('d M Y, h:i A') }}</dd>

                        <dt class="col-sm-4">Updated Date</dt>
                        <dd class="col-sm-8">{{ $user->updated_at->format('d M Y, h:i A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
        <a href="{{ route('profile.password.edit') }}" class="btn btn-outline-secondary">Change Password</a>
    </div>
@endsection