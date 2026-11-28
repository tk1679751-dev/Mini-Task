<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'planning';

        Task::create($data);

        return back()->with('success', 'Task added to the board.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($request, $task);
        $task->update($this->validated($request, true));

        return back()->with('success', 'Task updated.');
    }

    public function status(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($request, $task);
        $data = $request->validate(['status' => ['required', 'in:planning,doing,done']]);
        $task->update($data);

        return back()->with('success', 'Task moved to '.ucfirst($data['status']).'.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($request, $task);
        $task->delete();

        return back()->with('success', 'Task removed.');
    }

    private function validated(Request $request, bool $editing = false): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:planning,doing,done'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);
    }

    private function authorizeTask(Request $request, Task $task): void
    {
        abort_unless($request->user()->isAdmin() || $task->created_by === $request->user()->id || $task->assigned_to === $request->user()->id, 403);
    }
}
