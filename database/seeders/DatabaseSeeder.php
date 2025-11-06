<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 Admins
        $admins = User::factory()->count(3)->admin()->create();

        // Create 3 Managers
        $managers = User::factory()->count(3)->manager()->create();

        // Create 5 Users
        $users = User::factory()->count(5)->create();

        // Create 5 Projects (created by admins)
        $projects = Project::factory()->count(5)->create([
            'created_by' => fn () => $admins->random()->id,
        ]);

        // Create 10 Tasks (assigned to users)
        $tasks = Task::factory()->count(10)->create([
            'project_id' => fn () => $projects->random()->id,
            'assigned_to' => fn () => $users->random()->id,
        ]);

        // Create 10 Comments
        Comment::factory()->count(10)->create([
            'task_id' => fn () => $tasks->random()->id,
            'user_id' => fn () => $users->random()->id,
        ]);
    }
}
