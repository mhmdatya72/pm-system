<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Service for handling task assignments with validation and notifications.
 */
class TaskAssignmentService
{
    /**
     * Assign a task to a user with validation and notification.
     *
     * @param  Task  $task
     * @param  int  $userId
     * @return Task
     * @throws ValidationException
     */
    public function assignTask(Task $task, int $userId): Task
    {
        // Validate user exists
        $user = User::findOrFail($userId);

        // Validate assignment rules
        $this->validateAssignment($task, $user);

        // Assign task
        $task->assigned_to = $userId;
        $task->save();

        // Send notification (queued)
        $user->notify(new TaskAssignedNotification($task));

        return $task->fresh();
    }

    /**
     * Validate task assignment.
     *
     * @param  Task  $task
     * @param  User  $user
     * @return void
     * @throws ValidationException
     */
    protected function validateAssignment(Task $task, User $user): void
    {
        $validator = Validator::make([
            'task_id' => $task->id,
            'assigned_to' => $user->id,
        ], [
            'task_id' => 'required|exists:tasks,id',
            'assigned_to' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Additional business logic validation
        if ($task->assigned_to === $user->id) {
            throw ValidationException::withMessages([
                'assigned_to' => ['Task is already assigned to this user.'],
            ]);
        }
    }
}

