@extends('auth.layout', ['title' => 'Sign in'])

@section('content')
<div class="auth-form-wrap">
    <div class="mobile-brand"><span class="brand-mark">J</span>Jazzy<span>Task</span></div>
    <span class="eyebrow">Welcome back</span>
    <h2>Good to see you.</h2>
    <p class="auth-subtitle">Sign in to pick up where you left off.</p>
    <form method="POST" action="{{ route('login.store') }}" class="form-stack">
        @csrf
        <label class="field-label" for="email">Email address</label>
        <input class="text-input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required autofocus>
        <div class="field-heading"><label class="field-label" for="password">Password</label><a href="#" class="quiet-link">Forgot password?</a></div>
        <input class="text-input" type="password" id="password" name="password" placeholder="Enter your password" required>
        <label class="check-label"><input type="checkbox" name="remember"> <span>Keep me signed in</span></label>
        <button class="primary-button full-button" type="submit">Sign in <span>→</span></button>
    </form>
    <p class="auth-switch">New to JazzyTask? <a href="{{ route('register') }}">Create an account</a></p>
    <p class="demo-hint">Demo access: <strong>alex@minitask.test</strong> · password</p>
</div>
@endsection
