<?php

namespace App\Http\Requests;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * Shared by the panel and the API for both store and update.
 */
class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        $project = $this->route('project');

        $rules = [
            'title' => ['required', 'string', 'min:5', 'max:255', Rule::unique('projects', 'title')->ignore($project)],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'project_date' => ['nullable', 'date'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'repository_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['integer', 'exists:technologies,id'],
        ];

        // Without a rule these fields are dropped from validated(), so regular users cannot set them.
        if ($this->user()->can('publish', Project::class)) {
            $rules['status'] = ['required', Rule::enum(ProjectStatus::class)];
            $rules['is_featured'] = ['boolean'];
        }

        return $rules;
    }

    /**
     * Columns of the projects table only.
     *
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        return Arr::except($this->validated(), ['thumbnail', 'skills', 'technologies']);
    }
}
