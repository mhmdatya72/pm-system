<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = Task::all();
        $users = User::all();

        if ($tasks->isEmpty()) {
            $tasks = Task::factory()->count(10)->create();
        }

        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        Comment::factory()->count(10)->create([
            'task_id' => fn () => $tasks->random()->id,
            'user_id' => fn () => $users->random()->id,
        ]);
    }
}
