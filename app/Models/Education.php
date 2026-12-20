<?php

namespace App\Models;

use App\Models\Concerns\CachedList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use CachedList, HasFactory;

    public const CACHE_KEY = 'educations.all';

    public const CACHE_TTL = 3600;

    // Laravel would pluralise this to "education", so the table name is explicit.
    protected $table = 'educations';

    protected $fillable = ['institution', 'degree', 'major', 'start_year', 'end_year'];

    protected static function listQuery(): Builder
    {
        return static::query()->orderByDesc('start_year')->orderByDesc('id');
    }
}
