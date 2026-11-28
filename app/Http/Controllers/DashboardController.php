<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = Task::query()->with(['assignee', 'creator'])->latest();

        if (!$request->user()->isAdmin()) {
            $query->where(fn ($builder) => $builder
                ->where('created_by', $request->user()->id)
                ->orWhere('assigned_to', $request->user()->id));
        }

        $tasks = $query->get()->groupBy('status');

        return view('dashboard', [
            'tasks' => $tasks,
            'allTasks' => $tasks->flatten(),
            'members' => \App\Models\User::orderBy('name')->get(),
            'stats' => [
                'total' => $tasks->flatten()->count(),
                'planning' => $tasks->get('planning', collect())->count(),
                'doing' => $tasks->get('doing', collect())->count(),
                'done' => $tasks->get('done', collect())->count(),
            ],
        ]);
    }
}
