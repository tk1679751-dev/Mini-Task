@extends('layouts.app', ['title' => 'Team members'])

@section('content')
<header class="page-header compact-header"><div><div class="breadcrumb"><span>Workspace</span><i>/</i> Team members</div><h1>People behind the work.</h1><p class="page-subtitle">Manage access and keep ownership clear.</p></div><span class="member-count">{{ $users->count() }} {{ \Illuminate\Support\Str::plural('member', $users->count()) }}</span></header>
<section class="people-panel">
    <div class="people-panel-head"><div><h2>Team directory</h2><p>Roles control what each person can manage.</p></div><div class="legend"><span><i class="role-dot admin-dot"></i> Admin</span><span><i class="role-dot member-dot"></i> Member</span></div></div>
    <div class="people-table">
        <div class="people-row people-head"><span>Person</span><span>Role</span><span>Created</span><span>Assigned</span><span>Change role</span></div>
        @foreach($users as $user)
            <div class="people-row"><div class="person-cell"><span class="avatar avatar-md avatar-{{ $user->id % 5 }}">{{ strtoupper(substr($user->name, 0, 1)) }}</span><span><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></span></div><span><span class="role-pill role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></span><span class="muted-value">{{ $user->tasks_count }} {{ \Illuminate\Support\Str::plural('task', $user->tasks_count) }}</span><span class="muted-value">{{ $user->assigned_tasks_count }} {{ \Illuminate\Support\Str::plural('task', $user->assigned_tasks_count) }}</span><form method="POST" action="{{ route('team.role', $user) }}" class="role-form">@csrf @method('PATCH')<select name="role" onchange="this.form.submit()" class="role-select"><option value="member" @selected($user->role === 'member')>Member</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select></form></div>
        @endforeach
    </div>
</section>
@endsection
