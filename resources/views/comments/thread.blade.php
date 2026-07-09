{{-- Grouped chat view: task title as header, comments as bubbles oldest→newest,
     inline reply form per task (reuses existing tasks.comments.store route) --}}
@extends('layouts.app')

@section('title', ($internName ?? 'My') . ' Comments — InternTrack')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ $internName ? $internName . "'s Comments" : 'My Comments' }}</h4>
        @if ($backRoute)
            <a href="{{ $backRoute }}" class="btn btn-link">&larr; Back to Interns</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($tasks as $task)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $task->title }}</strong>
                <a href="{{ route('tasks.show', $task) }}" class="small">View task details</a>
            </div>
            <div class="card-body">
                @foreach ($task->comments as $comment)
                    <div class="d-flex mb-2 {{ $comment->isAuthoredBy(auth()->user()) ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="p-2 rounded {{ $comment->isAuthoredBy(auth()->user()) ? 'bg-primary text-white' : 'bg-light border' }}"
                             style="max-width: 70%;">
                            <div class="small {{ $comment->isAuthoredBy(auth()->user()) ? 'text-white-50' : 'text-muted' }}">
                                {{ $comment->user->name }}
                                <span class="badge bg-secondary">{{ $comment->user->isTeamLead() ? 'Team Lead' : 'Intern' }}</span>
                                &middot; {{ $comment->created_at->format('d M, h:i A') }}
                            </div>
                            <div>{{ $comment->comment }}</div>
                        </div>
                    </div>
                @endforeach

                {{-- Inline reply — same validation/route as the existing per-task section --}}
                <form action="{{ route('tasks.comments.store', $task) }}" method="POST" class="mt-3">
                    @csrf
                    <textarea name="comment" rows="2" maxlength="1000"
                              class="form-control @error('comment') is-invalid @enderror"
                              placeholder="Reply to this task...">{{ old('comment') }}</textarea>
                    @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <button type="submit" class="btn btn-sm btn-primary mt-2">Post Reply</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted">No commented tasks yet.</p>
    @endforelse
@endsection