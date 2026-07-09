{{-- Edit Intern form, pre-filled --}}
@extends('layouts.app')

@section('title', 'Edit Intern — InternTrack')

@section('content')
<h4 class="mb-3">Edit Intern</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('interns.update', $intern) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name', $intern->user->name) }}"
                    class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $intern->user->email) }}"
                    class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $intern->phone) }}"
                    class="form-control @error('phone') is-invalid @enderror">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Joining Date</label>
                <input type="date" name="joining_date"
                    value="{{ old('joining_date', $intern->joining_date->format('Y-m-d')) }}"
                    class="form-control @error('joining_date') is-invalid @enderror">
                @error('joining_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo</label>
                <div class="mb-2"><x-user-avatar :user="$intern->user" :size="60" :show-name="false" /></div>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png, image/jpeg">
                <div class="form-text">Upload a new photo only to replace the current one.</div>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status', $intern->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $intern->status) === 'inactive')>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">Update Intern</button>
                <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection