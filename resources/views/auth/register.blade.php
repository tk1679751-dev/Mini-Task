@extends('auth.layout', ['title' => 'Create account'])

@section('content')
<div class="auth-form-wrap">
    <div class="mobile-brand"><span class="brand-mark">J</span> Jazzy<span>Task</span></div>
    <span class="eyebrow">Start fresh</span>
    <h2>Create your space.</h2>
    <p class="auth-subtitle">A focused workspace for the work that matters.</p>
    <form method="POST" action="{{ route('register.store') }}" class="form-stack">
        @csrf
        <label class="field-label" for="name">Your name</label>
        <input class="text-input" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Alex Morgan" required autofocus>
        <label class="field-label" for="email">Email address</label>
        <input class="text-input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required>
        <label class="field-label" for="password">Create a password</label>
        <input class="text-input" type="password" id="password" name="password" placeholder="At least 8 characters" required>
        <label class="field-label" for="password_confirmation">Confirm password</label>
        <input class="text-input" type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat your password" required>
        <button class="primary-button full-button" type="submit">Create account <span>→</span></button>
    </form>
    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</div>
@endsection
