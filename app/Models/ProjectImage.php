<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProjectImage extends Model
{
    protected $fillable = ['path', 'caption', 'sort_order'];

    protected static function booted(): void
    {
        static::deleted(fn (ProjectImage $image) => Storage::disk('public')->delete($image->path));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => asset('storage/'.$this->path));
    }
}
