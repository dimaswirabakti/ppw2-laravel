<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Full list of a frequently read model. The model must define the
 * constants CACHE_KEY and CACHE_TTL (seconds), and listQuery().
 */
trait CachedList
{
    abstract protected static function listQuery(): Builder;

    public static function cachedAll(): Collection
    {
        return Cache::remember(static::CACHE_KEY, static::CACHE_TTL, fn () => static::listQuery()->get());
    }

    protected static function bootCachedList(): void
    {
        $flush = fn () => Cache::forget(static::CACHE_KEY);

        static::saved($flush);
        static::deleted($flush);
    }
}
