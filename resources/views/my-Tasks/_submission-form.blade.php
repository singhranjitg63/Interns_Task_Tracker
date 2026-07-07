{{-- Reusable submission form partial — §3.4 submission field table --}}
<div class="card">
    <div class="card-body">
        <h6 class="card-title">{{ $isResubmit ?? false ? 'Resubmit Your Work' : 'Submit Your Work' }}</h6>

        <form action="{{ route('task-submissions.store', $task) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Submission Note</label>
                <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Submission File</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                <div class="form-text">PDF, DOC, DOCX, ZIP, PNG, or JPG — max 10MB.</div>
                @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $isResubmit ?? false ? 'Resubmit Work' : 'Submit Work' }}
            </button>
        </form>
    </div>
</div>