{{-- Team Lead review screen — §3.5 --}}
@extends('layouts.app')

@section('title', 'Review Task — InternTrack')

@section('content')
    <h4 class="mb-3">Review: {{ $task->title }}</h4>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Submitted By</dt>
                <dd class="col-sm-9">{{ $task->assignedIntern->name }}</dd>

                <dt class="col-sm-3">Submitted At</dt>
                <dd class="col-sm-9">{{ $submission->submitted_at->format('d M Y, h:i A') }}</dd>

                <dt class="col-sm-3">Submission Note</dt>
                <dd class="col-sm-9">{{ $submission->note }}</dd>

                <dt class="col-sm-3">File</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('task-submissions.download', $submission) }}" class="btn btn-sm btn-outline-primary">
                        Download {{ $submission->file_name }}
                    </a>
                </dd>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tasks.review.store', $task) }}" method="POST">
                @csrf

                {{-- Decision --}}
                <div class="mb-3">
                    <label class="form-label d-block">Decision</label>
                    <div class="btn-group" role="group">
                        <input type="radio" class="btn-check" name="decision" id="decision-approve"
                               value="approved" {{ old('decision') === 'approved' ? 'checked' : '' }} required>
                        <label class="btn btn-outline-success" for="decision-approve">Approve</label>

                        <input type="radio" class="btn-check" name="decision" id="decision-reject"
                               value="rejected" {{ old('decision') === 'rejected' ? 'checked' : '' }} required>
                        <label class="btn btn-outline-danger" for="decision-reject">Reject</label>
                    </div>
                    @error('decision') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Review comment — optional either way --}}
                <div class="mb-3">
                    <label class="form-label">Review Comment (optional)</label>
                    <textarea name="review_comment" rows="3" class="form-control @error('review_comment') is-invalid @enderror">{{ old('review_comment') }}</textarea>
                    @error('review_comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Rejection reason — required only if rejecting --}}
                <div class="mb-3">
                    <label class="form-label">Rejection Reason (required if rejecting)</label>
                    <textarea name="rejection_reason" rows="3" class="form-control @error('rejection_reason') is-invalid @enderror">{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Submit Review</button>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection