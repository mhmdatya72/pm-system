<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use App\Services\TaskAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        protected TaskAssignmentService $taskAssignmentService
    ) {
    }

    /**
     * Display a listing of tasks for a project.
     */
    public function indexByProject(Request $request, Project $project): JsonResponse
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Task::with(['project', 'assignedUser', 'comments'])
            ->where('project_id', $project->id);

        // For regular users, only show their assigned tasks
        if ($request->user()->isUser()) {
            $query->where('assigned_to', $request->user()->id);
        }

        $tasks = $query->filterByStatus($status)
            ->searchByTitle($search)
            ->latest()
            ->get();

        return response()->json([
            'data' => TaskResource::collection($tasks),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): JsonResponse
    {
        return response()->json([
            'data' => new TaskResource($task->load(['project', 'assignedUser', 'comments', 'comments.user'])),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        $validated = $request->validated();

        $task = Task::create([
            ...$validated,
            'project_id' => $project->id,
            'status' => $validated['status'] ?? 'pending',
        ]);

        // Send notification if assigned_to is different from current user
        if ($task->assigned_to !== $request->user()->id) {
            $assignedUser = User::findOrFail($task->assigned_to);
            $assignedUser->notify(new TaskAssignedNotification($task));
        }

        return response()->json([
            'message' => 'Task created successfully',
            'data' => new TaskResource($task->load(['project', 'assignedUser', 'comments'])),
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $validated = $request->validated();

        $oldAssignedTo = $task->assigned_to;
        $task->update($validated);

        // Send notification if assigned_to changed
        if (isset($validated['assigned_to']) && $validated['assigned_to'] !== $oldAssignedTo) {
            $this->taskAssignmentService->assignTask($task, $validated['assigned_to']);
        }

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => new TaskResource($task->fresh()->load(['project', 'assignedUser', 'comments'])),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }
}
