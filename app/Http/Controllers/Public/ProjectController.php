<?php

namespace App\Http\Controllers\Public;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->published()
            ->with(['category', 'technologies'])
            ->search($request->query('search'))
            ->filter($request->only(['category', 'technology']))
            ->sortBy($request->query('sort'))
            ->paginate(9)
            ->withQueryString();

        return view('public.projects.index', [
            'projects' => $projects,
            'categories' => Category::cachedAll(),
            'technologies' => Technology::cachedAll(),
            'hasFilter' => $request->anyFilled(['search', 'category', 'technology']),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->status === ProjectStatus::Published, 404);

        $project->load(['category', 'technologies', 'skills', 'images']);

        return view('public.projects.show', ['project' => $project]);
    }
}
