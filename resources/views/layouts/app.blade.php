<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'InternTrack')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                    {{-- Photo avatar if uploaded (Module 8), otherwise initials fallback --}}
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
                    <li>
                        <a href="{{ route('profile.show') }}" class="dropdown-item">My Profile</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <aside class="bg-white border-end vh-100 sticky-top" style="width: 240px; top: 0;">

            <ul class="nav nav-pills flex-column px-2 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'text-dark' }}"
                        href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}">
                        Dashboard
                    </a>
                </li>
                <div class="px-2 pt-2 pb-1 text-uppercase text-muted small fw-semibold">
                    {{ auth()->user()->isTeamLead() ? 'Team Lead' : 'Intern' }}
                </div>
                @if (auth()->user()->isTeamLead())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('interns.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('interns.index') }}">
                        Interns
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('tasks.index') }}">
                        Tasks
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('reports.index') }}">
                        Reports
                    </a>
                </li>
                  {{-- NEW: Reviews — visible to both Team Lead and Intern --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('reviews.index') }}">
                        Reviews
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('my-tasks.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('my-tasks.index') }}">
                        My Tasks
                    </a>
                </li>
                @endif
                {{-- NEW: Submissions — visible to both Team Lead and Intern --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('task-submissions.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('task-submissions.index') }}">
                        Submissions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('comments.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('comments.index') }}">
                        Comments
                    </a>
                </li>
                {{-- Profile — visible to both Team Lead and Intern --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : 'text-dark' }}"
                        href="{{ route('profile.show') }}">
                        Profile
                    </a>
                </li>
            </ul>
        </aside>

        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>
    </div>
</body>

</html>