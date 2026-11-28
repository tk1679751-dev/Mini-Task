<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>if (localStorage.getItem('minitask-theme') === 'dark') document.documentElement.classList.add('dark');</script>
    <title>{{ $title ?? 'Welcome' }} · JazzyTask</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body class="auth-shell">
    <button class="theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode"><span class="theme-icon">☾</span><span class="theme-label">Dark mode</span><span class="theme-state">Off</span></button>
    <div class="auth-visual">
        <a class="brand brand-on-dark" href="{{ route('login') }}"><span class="brand-mark">J</span><span>Jazzy<span class="brand-light">Task</span></span></a>
        <div class="visual-copy">
            <span class="eyebrow">A calmer way to work</span>
            <h1>Make room for<br><em>good work.</em></h1>
            <p>Bring your team's plans, priorities, and progress into one clear space.</p>
        </div>
        <div class="visual-lines"></div>
        <div class="visual-note"><span>✦</span><span>Plans become progress<br>when everyone can see them.</span></div>
    </div>
    <main class="auth-panel">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
