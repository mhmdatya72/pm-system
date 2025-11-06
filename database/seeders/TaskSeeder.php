<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();
        $users = User::where('role', 'user')->get();

        if ($projects->isEmpty()) {
            $projects = Project::factory()->count(5)->create();
        }

        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        Task::factory()->count(10)->create([
            'project_id' => fn () => $projects->random()->id,
            'user_id' => fn () => $users->random()->id,
        ]);
    }
}
