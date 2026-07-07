@extends('layouts.guest')

@section('title', 'Login — InternTrack')

@section('content')
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white mb-2" style="width:3rem;height:3rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M9 4V2h6v2"/><path d="M9 11l2 2 4-4"/>
            </svg>
        </div>
        <h1 class="h4 fw-bold mb-0">InternTrack</h1>
        <p class="text-muted small mb-0">Task Management System</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-1">Welcome Back</h2>
            <p class="text-muted small mb-4">Sign in to your account</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-medium">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z" opacity="0"/><path d="M3 6l9 7 9-7"/><path d="M3 6h18v12H3z"/></svg>
                        </span>
                        <input type="email" id="email" name="email" value=""
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="you@example.com" required autofocus>
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        </span>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small text-decoration-none">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </form>

            <!-- <div class="bg-light rounded-3 p-3 mt-4 small">
                <p class="fw-semibold mb-1">Demo Credentials:</p>
                <p class="mb-0 text-muted">Team Lead: teamlead@internship.test / password</p>
                <p class="mb-0 text-muted">Intern: intern1@internship.test / password</p>
            </div> -->
        </div>
    </div>

    <p class="text-center text-muted small mt-4">&copy; {{ date('Y') }} InternTrack. All rights reserved.</p>

    <script>
        // toggle password visibility, matches the eye icon in the mockup
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
@endsection