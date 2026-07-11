<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'InternTrack')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    {{-- Bootstrap Icons — CDN only, no npm install needed --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand bg-white border-bottom px-3 sticky-top">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold" href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}">
            <span class="navbar-brand-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
            </span>
            InternTrack
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (auth()->user()->internProfile?->profilePhotoUrl())
                    <img src="{{ auth()->user()->internProfile->profilePhotoUrl() }}" alt="avatar"
                        class="rounded-circle object-fit-cover" style="width:2rem;height:2rem;">
                    @else
                    <span class="rounded-circle bg-secondary-subtle d-inline-flex align-items-center justify-content-center" style="width:2rem;height:2rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    @endif
                    <span class="text-start">
                        <span class="d-block small fw-medium">{{ auth()->user()->name }}</span>
                        <span class="d-block text-muted" style="font-size: 0.7rem;">
                            {{ auth()->user()->isTeamLead() ? 'Team Lead' : 'Intern' }}
                        </span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a href="{{ route('profile.show') }}" class="dropdown-item"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

       <div class="d-flex">
    <aside class="app-sidebar bg-white border-end vh-100 sticky-top" style="top: 0;">
            <ul class="nav nav-pills flex-column px-2 gap-1 mt-2">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : 'text-dark' }}"
                        href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <div class="px-2 pt-2 pb-1 text-uppercase text-muted small fw-semibold">
                    {{ auth()->user()->isTeamLead() ? 'Team Lead' : 'Intern' }}
                </div>

                @if (auth()->user()->isTeamLead())
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('interns.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('interns.index') }}">
                            <i class="bi bi-people"></i> Interns
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('tasks.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('tasks.index') }}">
                            <i class="bi bi-list-task"></i> Tasks
                        </a>
                    </li>

                    {{-- Reports — not built yet; guarded so it won't crash the sidebar --}}
                    @if (Route::has('reports.index'))
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('reports.*') ? 'active' : 'text-dark' }}"
                                href="{{ route('reports.index') }}">
                                <i class="bi bi-bar-chart"></i> Reports
                            </a>
                        </li>
                    @endif

                    {{-- Reviews — Team Lead only (see fix from earlier: intern must not see or access this) --}}
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('reviews.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('reviews.index') }}">
                            <i class="bi bi-clipboard-check"></i> Reviews
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('my-tasks.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('my-tasks.index') }}">
                            <i class="bi bi-card-checklist"></i> My Tasks
                        </a>
                    </li>
                @endif

                {{-- Submissions index — not built yet (only store/show/download exist); guarded --}}
                @if (Route::has('task-submissions.index'))
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('task-submissions.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('task-submissions.index') }}">
                            <i class="bi bi-upload"></i> Submissions
                        </a>
                    </li>
                @endif

                {{-- Comments index — not built as a standalone page (needs a {task}); guarded --}}
                @if (Route::has('comments.index'))
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('comments.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('comments.index') }}">
                            <i class="bi bi-chat-dots"></i> Comments
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('profile.show') }}">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
            </ul>
      

         </aside>
    <main class="app-main flex-grow-1 p-4">
        @yield('content')
    </main>
</div>
</body>

</html>