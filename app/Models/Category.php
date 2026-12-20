<?php

namespace App\Models;

use App\Models\Concerns\CachedList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use CachedList, HasFactory;

    public const CACHE_KEY = 'categories.all';

    public const CACHE_TTL = 3600;

    protected $fillable = ['name', 'slug'];

    protected static function listQuery(): Builder
    {
        return static::query()->orderBy('name');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
