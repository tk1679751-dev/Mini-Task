@extends('layouts.app', ['title' => 'Overview'])

@section('content')
<header class="page-header">
    <div>
        <div class="breadcrumb"><span>Workspace</span><i>/</i> Overview</div>
        <h1>Good morning, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} <span class="wave">✦</span></h1>
        <p class="page-subtitle">Here’s the pulse of your work today.</p>
    </div>
    <button class="primary-button" data-open-modal="task-modal">New task <span>＋</span></button>
</header>

<section class="stat-grid" aria-label="Task summary">
    <div class="stat-card stat-total"><span class="stat-icon">✦</span><div><small>All tasks</small><strong>{{ $stats['total'] }}</strong></div><span class="stat-trend">↗</span></div>
    <div class="stat-card"><span class="stat-icon planning-icon">◌</span><div><small>Planning</small><strong>{{ $stats['planning'] }}</strong></div><span class="stat-caption">To start</span></div>
    <div class="stat-card"><span class="stat-icon doing-icon">◒</span><div><small>In progress</small><strong>{{ $stats['doing'] }}</strong></div><span class="stat-caption">Moving along</span></div>
    <div class="stat-card"><span class="stat-icon done-icon">✓</span><div><small>Completed</small><strong>{{ $stats['done'] }}</strong></div><span class="stat-caption">Nice work</span></div>
</section>

<div class="board-toolbar">
    <div><h2>Task board</h2><p>Move work forward, one clear step at a time.</p></div>
    <div class="toolbar-actions">
        <div class="search-box"><span>⌕</span><input type="search" id="task-search" placeholder="Search tasks..."></div>
        <select class="filter-select" id="priority-filter" aria-label="Filter by priority"><option value="all">All priorities</option><option value="high">High priority</option><option value="medium">Medium priority</option><option value="low">Low priority</option></select>
    </div>
</div>

<section class="board" id="my-tasks">
    @php($columns = [
        'planning' => ['label' => 'Planning', 'hint' => 'Ideas taking shape', 'color' => 'purple', 'icon' => '◌'],
        'doing' => ['label' => 'Doing', 'hint' => 'Work in motion', 'color' => 'orange', 'icon' => '◒'],
        'done' => ['label' => 'Done', 'hint' => 'A little momentum', 'color' => 'green', 'icon' => '✓'],
    ])
    @foreach($columns as $status => $column)
        <div class="board-column" data-column="{{ $status }}">
            <div class="column-header"><div><span class="column-title"><span class="column-dot {{ $column['color'] }}">{{ $column['icon'] }}</span>{{ $column['label'] }} <b>{{ $stats[$status] }}</b></span><small>{{ $column['hint'] }}</small></div><button class="column-more" aria-label="Column options">···</button></div>
            <div class="task-list">
                @forelse($tasks->get($status, collect()) as $task)
                    <article class="task-card" data-task-card data-priority="{{ $task->priority }}" data-search="{{ strtolower($task->title.' '.$task->description) }}">
                        <div class="task-card-top"><span class="priority priority-{{ $task->priority }}"><i></i>{{ ucfirst($task->priority) }}</span><button class="card-more" aria-label="Task options">···</button></div>
                        <h3>{{ $task->title }}</h3>
                        @if($task->description)<p>{{ $task->description }}</p>@endif
                        <div class="task-card-bottom">
                            <div class="assignee" title="{{ $task->assignee?->name ?? 'Unassigned' }}"><span class="avatar avatar-xs avatar-{{ ($task->assigned_to ?? $task->id) % 5 }}">{{ $task->assignee ? strtoupper(substr($task->assignee->name, 0, 1)) : '?' }}</span><span>{{ $task->assignee?->name ?? 'Unassigned' }}</span></div>
                            @if($task->due_date)<span class="due-date {{ $task->isLate() ? 'late' : '' }}">◷ {{ $task->due_date->format('M j') }}</span>@endif
                        </div>
                        <div class="card-actions">
                            @if($status !== 'planning')<form method="POST" action="{{ route('tasks.status', $task) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status === 'done' ? 'doing' : 'planning' }}"><button type="submit">← Back</button></form>@endif
                            @if($status !== 'done')<form method="POST" action="{{ route('tasks.status', $task) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $status === 'planning' ? 'doing' : 'done' }}"><button type="submit">{{ $status === 'doing' ? 'Complete' : 'Start' }} →</button></form>@endif
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Remove this task?')">@csrf @method('DELETE')<button class="delete-action" type="submit" aria-label="Delete task">×</button></form>
                        </div>
                    </article>
                @empty
                    <div class="empty-column"><span>{{ $column['icon'] }}</span><p>No tasks here yet.</p><small>Everything starts with an idea.</small></div>
                @endforelse
            </div>
            @if($status === 'planning')<button class="add-inline" data-open-modal="task-modal">＋ Add a task</button>@endif
        </div>
    @endforeach
</section>

<div class="modal-backdrop" id="task-modal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="task-modal-title">
        <button class="modal-close" data-close-modal aria-label="Close">×</button>
        <span class="eyebrow">New item</span><h2 id="task-modal-title">Add a task</h2><p class="modal-subtitle">Give the next step a clear shape.</p>
        <form method="POST" action="{{ route('tasks.store') }}" class="form-stack">
            @csrf
            <label class="field-label" for="task-title">Task title</label><input class="text-input" id="task-title" name="title" placeholder="What needs doing?" required maxlength="140">
            <label class="field-label" for="task-description">Description <span class="optional">Optional</span></label><textarea class="text-input textarea" id="task-description" name="description" placeholder="Add a little context..."></textarea>
            <div class="form-row"><div><label class="field-label" for="task-priority">Priority</label><select class="text-input" id="task-priority" name="priority"><option value="medium">Medium</option><option value="high">High</option><option value="low">Low</option></select></div><div><label class="field-label" for="task-due">Due date <span class="optional">Optional</span></label><input class="text-input" type="date" id="task-due" name="due_date"></div></div>
            <label class="field-label" for="task-assignee">Assign to</label><select class="text-input" id="task-assignee" name="assigned_to"><option value="">Keep unassigned</option>@foreach($members as $member)<option value="{{ $member->id }}">{{ $member->name }} · {{ ucfirst($member->role) }}</option>@endforeach</select>
            <button class="primary-button full-button" type="submit">Create task <span>→</span></button>
        </form>
    </div>
</div>
@endsection
