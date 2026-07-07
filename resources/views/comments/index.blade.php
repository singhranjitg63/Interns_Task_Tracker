{{-- Standalone comments page for a task --}}
@extends('layouts.app')

@section('title', 'Comments — InternTrack')

@section('content')
    <h4 class="mb-3">Comments: {{ $task->title }}</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @include('comments._section', ['task' => $task])

    <a href="{{ url()->previous() }}" class="btn btn-link ps-0 mt-3">&larr; Back</a>
@endsection