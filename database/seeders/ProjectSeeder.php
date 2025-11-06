<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            $admins = User::factory()->count(3)->admin()->create();
        }

        Project::factory()->count(5)->create([
            'user_id' => fn () => $admins->random()->id,
        ]);
    }
}
