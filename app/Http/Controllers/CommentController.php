<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of comments for a task.
     */
    public function indexByTask(Request $request, Task $task): JsonResponse
    {
        // For regular users, only show comments on their assigned tasks
        if ($request->user()->isUser() && $task->assigned_to !== $request->user()->id) {
            return response()->json([
                'message' => 'You can only view comments on your assigned tasks.',
            ], 403);
        }

        $comments = Comment::with(['task', 'user'])
            ->where('task_id', $task->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => CommentResource::collection($comments),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request, Task $task): JsonResponse
    {
        $validated = $request->validated();

        $comment = Comment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return response()->json([
            'message' => 'Comment created successfully',
            'data' => new CommentResource($comment->load(['task', 'user'])),
        ], 201);
    }
}
