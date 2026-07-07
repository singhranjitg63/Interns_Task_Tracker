{{-- Create Task form --}}
@extends('layouts.app')

@section('title', 'Create Task — InternTrack')

@section('content')
    <h4 class="mb-3">Create Task</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf

                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Assign to Intern</label>
                    <select name="assigned_intern_id" class="form-select @error('assigned_intern_id') is-invalid @enderror">
                        <option value="">-- Select an active intern --</option>
                        @foreach ($interns as $intern)
                            <option value="{{ $intern->user_id }}" @selected((int) old('assigned_intern_id') === $intern->user_id)>
                                {{ $intern->user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_intern_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('priority') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="form-control @error('deadline') is-invalid @enderror">
                    @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Attachment (optional)</label>
                    <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                    <div class="form-text">PDF, DOC, DOCX, PNG, or JPG — max 5MB.</div>
                    @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Create Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection