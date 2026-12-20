<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrashedProjectController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        $projects = Project::onlyTrashed()
            ->with('user')
            ->visibleTo($request->user())
            ->latest('deleted_at')
            ->paginate(10);

        return view('panel.projects.trash', ['projects' => $projects]);
    }

    // Restore a trashed project.
    public function update(Project $project): RedirectResponse
    {
        $this->authorize('restore', $project);

        $project->restore();

        return redirect()->route('panel.trashed-projects.index')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    // Delete permanently. Files are removed by the model's forceDeleting hook.
    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('forceDelete', $project);

        $project->forceDelete();

        return redirect()->route('panel.trashed-projects.index')
            ->with('success', 'Project dihapus permanen.');
    }
}
