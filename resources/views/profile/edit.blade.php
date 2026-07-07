{{-- Edit Profile — only name, phone, photo are editable --}}
@extends('layouts.app')

@section('title', 'Edit Profile — InternTrack')

@section('content')
    <h4 class="mb-3">Edit Profile</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-12 text-center">
                    @if ($profile->profilePhotoUrl())
                        <img src="{{ $profile->profilePhotoUrl() }}" alt="Current photo"
                             class="rounded-circle object-fit-cover mb-2" style="width:100px;height:100px;">
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Profile Photo</label>
                    <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
                    <div class="form-text">JPG, JPEG, PNG, or WEBP — max 2MB.</div>
                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Read-only fields: shown but disabled, never submitted --}}
                <div class="col-md-6">
                    <label class="form-label">Joining Date</label>
                    <input type="text" value="{{ $profile->joining_date->format('d M Y') }}" class="form-control" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <input type="text" value="{{ ucfirst($profile->status) }}" class="form-control" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <input type="text" value="{{ $user->isTeamLead() ? 'Team Lead' : 'Intern' }}" class="form-control" disabled>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection