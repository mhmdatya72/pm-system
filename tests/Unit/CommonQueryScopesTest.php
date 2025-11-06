<?php

namespace Tests\Unit;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommonQueryScopesTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_by_status_works(): void
    {
        Task::factory()->create(['status' => 'pending']);
        Task::factory()->create(['status' => 'in-progress']);
        Task::factory()->create(['status' => 'done']);

        $pendingTasks = Task::filterByStatus('pending')->get();
        $this->assertCount(1, $pendingTasks);
        $this->assertEquals('pending', $pendingTasks->first()->status);
    }

    public function test_filter_by_status_returns_all_when_null(): void
    {
        Task::factory()->count(3)->create();

        $allTasks = Task::filterByStatus(null)->get();
        $this->assertCount(3, $allTasks);
    }

    public function test_search_by_title_works(): void
    {
        Task::factory()->create(['title' => 'Test Task']);
        Task::factory()->create(['title' => 'Another Task']);
        Task::factory()->create(['title' => 'Different Title']);

        $results = Task::searchByTitle('Test')->get();
        $this->assertCount(1, $results);
        $this->assertStringContainsString('Test', $results->first()->title);
    }

    public function test_search_by_title_returns_all_when_null(): void
    {
        Task::factory()->count(3)->create();

        $allTasks = Task::searchByTitle(null)->get();
        $this->assertCount(3, $allTasks);
    }

    public function test_scopes_work_together(): void
    {
        Task::factory()->create(['title' => 'Test Task', 'status' => 'pending']);
        Task::factory()->create(['title' => 'Test Task', 'status' => 'done']);
        Task::factory()->create(['title' => 'Other Task', 'status' => 'pending']);

        $results = Task::filterByStatus('pending')
            ->searchByTitle('Test')
            ->get();

        $this->assertCount(1, $results);
        $this->assertEquals('pending', $results->first()->status);
        $this->assertStringContainsString('Test', $results->first()->title);
    }
}
