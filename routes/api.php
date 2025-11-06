<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\LogApiRequest;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated routes
Route::middleware(['auth:sanctum', LogApiRequest::class])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Project APIs
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::post('/projects', [ProjectController::class, 'store'])->middleware('role:admin');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->middleware('role:admin');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->middleware('role:admin');

    // Task APIs
    Route::get('/projects/{project}/tasks', [TaskController::class, 'indexByProject']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->middleware('role:manager');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->middleware('role:manager,user');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->middleware('role:manager');

    // Comment APIs
    Route::get('/tasks/{task}/comments', [CommentController::class, 'indexByTask']);
    Route::post('/tasks/{task}/comments', [CommentController::class, 'store']);
});
