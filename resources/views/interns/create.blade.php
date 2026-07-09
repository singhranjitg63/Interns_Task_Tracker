{{-- Add Intern form --}}
@extends('layouts.app')

@section('title', 'Add Intern — InternTrack')

@section('content')
<h4 class="mb-3">Add Intern</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('interns.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="form-control @error('phone') is-invalid @enderror">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date') }}"
                    class="form-control @error('joining_date') is-invalid @enderror">
                @error('joining_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo (optional)</label>
                <input type="file" name="image" id="intern-image-input"
                    class="form-control @error('image') is-invalid @enderror"
                    accept="image/png, image/jpeg" onchange="document.getElementById('intern-image-preview').src = URL.createObjectURL(this.files[0])">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img id="intern-image-preview" src="https://ui-avatars.com/api/?name=New+Intern" class="rounded-circle mt-2" width="60" height="60" style="object-fit:cover;">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status')==='active' )>Active</option>
                    <option value="inactive" @selected(old('status')==='inactive' )>Inactive</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary">Save Intern</button>
                <a href="{{ route('interns.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection