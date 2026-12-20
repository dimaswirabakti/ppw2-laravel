<?php

namespace App\Models;

use App\Models\Concerns\CachedList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    use CachedList, HasFactory;

    public const CACHE_KEY = 'categories.all';

    public const CACHE_TTL = 3600;

    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        // The slug is set once, so filter URLs such as ?category=web keep working after a rename.
        static::creating(function (Category $category) {
            if (filled($category->slug)) {
                return;
            }

            $base = Str::slug($category->name) ?: 'kategori';
            $slug = $base;

            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }

            $category->slug = $slug;
        });

        // Cached featured projects carry their category, so they go stale on rename or delete.
        $flush = function () {
            Cache::forget(Project::FEATURED_CACHE_KEY);
        };

        static::saved($flush);
        static::deleted($flush);
    }

    protected static function listQuery(): Builder
    {
        return static::query()->orderBy('name');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
