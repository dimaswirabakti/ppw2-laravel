<?php

namespace App\Models;

use App\Models\Concerns\CachedList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use CachedList, HasFactory;

    public const CACHE_KEY = 'experiences.all';

    public const CACHE_TTL = 3600;

    protected $fillable = ['company', 'position', 'start_date', 'end_date', 'description'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    protected static function listQuery(): Builder
    {
        return static::query()->orderByDesc('start_date')->orderByDesc('id');
    }
}
