<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::query()
            ->visibleTo($request->user())
            ->with(['category', 'user'])
            ->search($request->query('search'))
            ->filter($request->only(['category', 'status']))
            ->sortBy($request->query('sort'))
            ->paginate(10)
            ->withQueryString();

        return view('panel.projects.index', [
            'projects' => $projects,
            'categories' => Category::cachedAll(),
            'hasFilter' => $request->anyFilled(['search', 'category', 'status']),
            'trashedCount' => Project::onlyTrashed()->visibleTo($request->user())->count(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);

        return view('panel.projects.create', $this->formData(new Project));
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $project = $request->user()->projects()->create($request->projectData());
        $project->syncTags($request->validated());

        if ($request->hasFile('thumbnail')) {
            $project->replaceThumbnail($request->file('thumbnail'));
        }

        return redirect()->route('panel.projects.edit', $project)
            ->with('success', 'Project berhasil dibuat. Tambahkan gambar galeri bila perlu.');
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        $project->load(['skills', 'technologies', 'images']);

        return view('panel.projects.edit', $this->formData($project));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $project->update($request->projectData());
        $project->syncTags($request->validated());

        if ($request->hasFile('thumbnail')) {
            $project->replaceThumbnail($request->file('thumbnail'));
        }

        return redirect()->route('panel.projects.edit', $project)
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('panel.projects.index')
            ->with('success', 'Project dipindahkan ke Trash.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'categories' => Category::cachedAll(),
            'skills' => Skill::cachedAll(),
            'technologies' => Technology::cachedAll(),
        ];
    }
}
