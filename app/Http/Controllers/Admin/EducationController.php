<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        return view('admin.educations.index', ['educations' => Education::cachedAll()]);
    }

    public function create(): View
    {
        return view('admin.educations.create', ['education' => new Education]);
    }

    public function store(EducationRequest $request): RedirectResponse
    {
        Education::create($request->validated());

        return redirect()->route('admin.educations.index')->with('success', 'Pendidikan ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('admin.educations.edit', ['education' => $education]);
    }

    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $education->update($request->validated());

        return redirect()->route('admin.educations.index')->with('success', 'Pendidikan diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('admin.educations.index')->with('success', 'Pendidikan dihapus.');
    }
}
