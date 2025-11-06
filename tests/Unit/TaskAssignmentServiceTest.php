<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TaskAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskAssignmentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TaskAssignmentService();
        Notification::fake();
    }

    public function test_assign_task_successfully(): void
    {
        $task = Task::factory()->create();
        $user = User::factory()->create();

        $result = $this->service->assignTask($task, $user->id);

        $this->assertEquals($user->id, $result->assigned_to);
        Notification::assertSentTo($user, \App\Notifications\TaskAssignedNotification::class);
    }

    public function test_assign_task_throws_exception_for_invalid_user(): void
    {
        $task = Task::factory()->create();

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $this->service->assignTask($task, 99999);
    }

    public function test_assign_task_throws_exception_when_already_assigned(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->expectException(ValidationException::class);
        $this->service->assignTask($task, $user->id);
    }
}
