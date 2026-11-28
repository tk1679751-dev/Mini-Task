<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>if (localStorage.getItem('minitask-theme') === 'dark') document.documentElement.classList.add('dark');</script>
    <title>{{ $title ?? 'Workspace' }} · JazzyTask</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">J</span>
            <span>Jazzy<span class="brand-light">Task</span></span>
        </a>

        <div class="workspace-switcher">
            <span class="workspace-icon">✦</span>
            <span><small>WORKSPACE</small><strong>Jazzy Studio</strong></span>
            <span class="chevron">⌄</span>
        </div>

        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode">
            <span class="theme-icon">☾</span><span class="theme-label">Dark mode</span><span class="theme-state">Off</span>
        </button>

        <nav class="main-nav">
            <span class="nav-label">Workspace</span>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">▦</span> Overview</a>
            @if(auth()->user()->isAdmin())
                <a class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}"><span class="nav-icon">♧</span> Team members</a>
            @endif
            <span class="nav-label nav-label-spaced">Your space</span>
            <a class="nav-link" href="{{ route('dashboard') }}#my-tasks"><span class="nav-icon">◷</span> My tasks</a>
            <a class="nav-link" href="{{ route('dashboard') }}#completed"><span class="nav-icon">✓</span> Completed</a>
        </nav>

        <div class="sidebar-footer">
            <div class="tip-card">
                <span class="tip-spark">✦</span>
                <strong>Keep it moving</strong>
                <p>Small steps make strong progress.</p>
            </div>
            <div class="profile-row">
                <span class="avatar avatar-small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="profile-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span>
                <form method="POST" action="{{ route('logout') }}"><button class="icon-button" title="Sign out" aria-label="Sign out">↗</button>@csrf</form>
            </div>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
            <div class="flash flash-success"><span>✓</span> {{ session('success') }}<button onclick="this.parentElement.remove()">×</button></div>
        @endif
        @if($errors->any())
            <div class="flash flash-error"><span>!</span> {{ $errors->first() }}<button onclick="this.parentElement.remove()">×</button></div>
        @endif
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
