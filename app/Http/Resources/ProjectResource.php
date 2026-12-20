<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Project
 */
class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'status' => $this->status->value,
            'is_featured' => $this->is_featured,
            'thumbnail_url' => $this->thumbnail_url,
            'project_date' => $this->project_date?->toDateString(),
            'project_url' => $this->project_url,
            'repository_url' => $this->repository_url,
            'category' => $this->whenLoaded('category', fn () => $this->category?->only(['name', 'slug'])),
            'technologies' => $this->whenLoaded('technologies', fn () => $this->technologies->map->only(['name', 'slug'])),
            'skills' => $this->whenLoaded('skills', fn () => $this->skills->pluck('name')),
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($image) => [
                'url' => $image->url,
                'caption' => $image->caption,
            ])),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
