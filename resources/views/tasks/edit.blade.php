{{-- Edit Task form — only reachable while task->isEditable() (enforced by policy) --}}
@extends('layouts.app')

@section('title', 'Edit Task — InternTrack')

@section('content')
    <h4 class="mb-3">Edit Task</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf @method('PUT')

                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Assign to Intern</label>
                    <select name="assigned_intern_id" class="form-select @error('assigned_intern_id') is-invalid @enderror">
                        @foreach ($interns as $intern)
                            <option value="{{ $intern->user_id }}"
                                @selected((int) old('assigned_intern_id', $task->assigned_intern_id) === $intern->user_id)>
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
                            <option value="{{ $value }}" @selected(old('priority', $task->priority) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline', $task->deadline->format('Y-m-d')) }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="form-control @error('deadline') is-invalid @enderror">
                    @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Attachment</label>
                    @if ($task->attachment_path)
                        <div class="form-text mb-1">
                            Current: <a href="{{ Storage::url($task->attachment_path) }}" target="_blank">view file</a>
                        </div>
                    @endif
                    <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                    <div class="form-text">Upload a new file only if you want to replace the current one.</div>
                    @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Update Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection