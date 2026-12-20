<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $projects = Project::query()
            ->published()
            ->with(['category', 'technologies'])
            ->search($request->query('search'))
            ->filter($request->only(['category', 'technology']))
            ->sortBy($request->query('sort'))
            ->paginate(min($request->integer('per_page', 10), 50))
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    // Own projects in every status. Admins get all of them.
    public function mine(Request $request): AnonymousResourceCollection
    {
        $projects = Project::query()
            ->visibleTo($request->user())
            ->with(['category', 'technologies'])
            ->search($request->query('search'))
            ->filter($request->only(['category', 'technology', 'status']))
            ->sortBy($request->query('sort'))
            ->paginate(min($request->integer('per_page', 10), 50))
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project): ProjectResource
    {
        abort_unless($project->status === ProjectStatus::Published, 404);

        return new ProjectResource($project->load(['category', 'technologies', 'skills', 'images']));
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $project = $request->user()->projects()->create($request->projectData());
        $project->syncTags($request->validated());

        if ($request->hasFile('thumbnail')) {
            $project->replaceThumbnail($request->file('thumbnail'));
        }

        return (new ProjectResource($project->load(['category', 'technologies', 'skills', 'images'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(ProjectRequest $request, Project $project): ProjectResource
    {
        $this->authorize('update', $project);

        $project->update($request->projectData());
        $project->syncTags($request->validated());

        if ($request->hasFile('thumbnail')) {
            $project->replaceThumbnail($request->file('thumbnail'));
        }

        return new ProjectResource($project->load(['category', 'technologies', 'skills', 'images']));
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json(status: 204);
    }
}
