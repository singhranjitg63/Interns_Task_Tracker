{{-- Profile page: detail card (photo/name/email/phone/joining date/status) + password card below --}}
@extends('layouts.app')

@section('title', 'My Profile — InternTrack')

@section('content')
    <h4 class="mb-3">Profile</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ============ Detail card ============ --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf @method('PUT')

                <div class="col-12 d-flex align-items-center gap-3 mb-2">
                    <x-user-avatar :user="$user" :size="90" :show-name="false" />
                    <div>
                        <label class="form-label mb-1">Change Photo</label>
                        <input type="file" name="image" class="form-control form-control-sm @error('image') is-invalid @enderror">
                        <div class="form-text">JPG or PNG, max 2MB.</div>
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if ($user->isTeamLead())
                            <div class="form-text text-warning">Team Lead photo upload isn't stored yet — only Intern photos persist (via intern_profiles).</div>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                @if ($user->isIntern())
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->internProfile?->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Joining Date</label>
                        <input type="text" value="{{ $user->internProfile?->joining_date?->format('d M Y') }}"
                               class="form-control" disabled>
                        <div class="form-text">Set by your Team Lead — not self-editable.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <input type="text" value="{{ ucfirst($user->internProfile?->status) }}" class="form-control" disabled>
                    </div>
                @endif

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary">Save Profile</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============ Change password card — unchanged ============ --}}
    <div class="card">
        <div class="card-body">
            <h6 class="card-title">Change Password</h6>
            <form action="{{ route('profile.password.update') }}" method="POST" class="row g-3">
                @csrf @method('PUT')

                <div class="col-md-4">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-outline-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection