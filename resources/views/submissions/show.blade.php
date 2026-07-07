{{-- Standalone submission detail — reachable by owning intern or Team Lead --}}
@extends('layouts.app')

@section('title', 'Submission — InternTrack')

@section('content')
    <h4 class="mb-3">Submission for: {{ $submission->task->title }}</h4>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Submitted By</dt>
                <dd class="col-sm-9">{{ $submission->intern->name }}</dd>

                <dt class="col-sm-3">Submitted At</dt>
                <dd class="col-sm-9">{{ $submission->submitted_at->format('d M Y, h:i A') }}</dd>

                <dt class="col-sm-3">Note</dt>
                <dd class="col-sm-9">{{ $submission->note }}</dd>

                <dt class="col-sm-3">File</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('task-submissions.download', $submission) }}" class="btn btn-sm btn-outline-primary">
                        Download {{ $submission->file_name }}
                    </a>
                </dd>

                @if ($submission->isReviewed())
                    <dt class="col-sm-3">Review Decision</dt>
                    <dd class="col-sm-9">
                        <span class="badge {{ $submission->isApproved() ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($submission->review->decision) }}
                        </span>
                    </dd>
                @endif
            </dl>
        </div>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-link ps-0">&larr; Back</a>
@endsection