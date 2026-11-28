<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'alex@minitask.test'],
            ['name' => 'Alex Morgan', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        $designer = User::updateOrCreate(
            ['email' => 'jordan@minitask.test'],
            ['name' => 'Jordan Lee', 'password' => Hash::make('password'), 'role' => 'member']
        );
        $engineer = User::updateOrCreate(
            ['email' => 'sam@minitask.test'],
            ['name' => 'Sam Rivera', 'password' => Hash::make('password'), 'role' => 'member']
        );

        Task::updateOrCreate(
            ['title' => 'Polish the onboarding flow'],
            ['description' => 'Review the first-run experience and tighten the welcome copy.', 'status' => 'planning', 'priority' => 'high', 'due_date' => now()->addDays(4), 'created_by' => $admin->id, 'assigned_to' => $designer->id]
        );
        Task::updateOrCreate(
            ['title' => 'Add task filters'],
            ['description' => 'Let the team filter by priority and owner from the board header.', 'status' => 'doing', 'priority' => 'medium', 'due_date' => now()->addDays(2), 'created_by' => $admin->id, 'assigned_to' => $engineer->id]
        );
        Task::updateOrCreate(
            ['title' => 'Set up the project space'],
            ['description' => 'Create the shared workspace structure and invite the first contributors.', 'status' => 'done', 'priority' => 'low', 'due_date' => now()->subDay(), 'created_by' => $admin->id, 'assigned_to' => $admin->id]
        );
    }
}
