{{-- Change Password --}}
@extends('layouts.app')

@section('title', 'Change Password — InternTrack')

@section('content')
    <h4 class="mb-3">Change Password</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('profile.password.update') }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6"></div>

                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection