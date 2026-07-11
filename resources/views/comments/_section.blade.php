{{-- Comments section — included on both tasks.show (Team Lead) and my-tasks.show (Intern) --}}
<div class="card mt-3">
    <div class="card-body">
        <h6 class="card-title mb-3">Comments</h6>

        {{-- List: commenter name, role, text, time --}}
        @forelse ($task->comments()->with('user.role')->get() as $comment)
        <div class="d-flex justify-content-between border-bottom py-2 {{ $comment->isAuthoredBy(auth()->user()) ? 'bg-light' : '' }}">
            <div>
                <strong>{{ $comment->user->name }}</strong>
                <span class="badge {{ $comment->user->isTeamLead() ? 'bg-success' : 'bg-secondary' }} ms-1">
                    {{ $comment->user->isTeamLead() ? 'Team Lead' : 'Intern' }}
                </span>
                @if ($comment->isAuthoredBy(auth()->user()))
                <span class="badge bg-primary ms-1">You</span>
                @endif
                <p class="mb-0 mt-1">{{ $comment->comment }}</p>
            </div>
            <small class="text-muted text-nowrap ms-2">{{ $comment->created_at->format('d M Y, h:i A') }}</small>
        </div>
        @empty
        <p class="text-muted mb-3">No comments yet.</p>
        @endforelse

        {{-- New comment form --}}
        <form action="{{ route('tasks.comments.store', $task) }}" method="POST" class="mt-3">
            @csrf
            <textarea name="comment" rows="2" maxlength="1000"
                class="form-control @error('comment') is-invalid @enderror"
                placeholder="Write a comment...">{{ old('comment') }}</textarea>
            @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <button type="submit" class="btn btn-sm btn-primary mt-2">Post Comment</button>
        </form>
    </div>
</div>