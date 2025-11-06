<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');

        $cacheKey = "projects_list_{$search}";

        $projects = Cache::remember($cacheKey, 3600, function () use ($search) {
            return Project::with(['creator', 'tasks'])
                ->searchByTitle($search)
                ->latest()
                ->get();
        });

        return response()->json([
            'data' => ProjectResource::collection($projects),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $project = Project::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        $this->clearProjectsCache();

        return response()->json([
            'message' => 'Project created successfully',
            'data' => new ProjectResource($project->load(['creator', 'tasks'])),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'data' => new ProjectResource($project->load(['creator', 'tasks', 'tasks.assignedUser', 'tasks.comments'])),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $validated = $request->validated();

        $project->update($validated);

        $this->clearProjectsCache();

        return response()->json([
            'message' => 'Project updated successfully',
            'data' => new ProjectResource($project->fresh()->load(['creator', 'tasks'])),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        $this->clearProjectsCache();

        return response()->json([
            'message' => 'Project deleted successfully',
        ]);
    }

    /**
     * Clear all projects cache.
     */
    protected function clearProjectsCache(): void
    {
        // Clear cache for common query combinations
        $searches = [null, ''];

        foreach ($searches as $search) {
            $cacheKey = "projects_list_{$search}";
            Cache::forget($cacheKey);
        }
    }
}
