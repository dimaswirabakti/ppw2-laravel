<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectImageRequest;
use App\Http\Requests\UpdateProjectImageRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;

class ProjectImageController extends Controller
{
    public function store(StoreProjectImageRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $order = (int) $project->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'path' => $file->store("gallery/{$project->id}", 'public'),
                'caption' => $request->input('caption'),
                'sort_order' => ++$order,
            ]);
        }

        return redirect()->route('panel.projects.edit', $project)
            ->with('success', count($request->file('images')).' gambar ditambahkan ke galeri.');
    }

    public function update(UpdateProjectImageRequest $request, Project $project, ProjectImage $image): RedirectResponse
    {
        $this->authorize('update', $project);

        $image->update(['caption' => $request->validated('caption')]);

        return redirect()->route('panel.projects.edit', $project)
            ->with('success', 'Keterangan gambar diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image): RedirectResponse
    {
        $this->authorize('update', $project);

        $image->delete();

        return redirect()->route('panel.projects.edit', $project)
            ->with('success', 'Gambar dihapus dari galeri.');
    }
}
