<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    public const FEATURED_CACHE_KEY = 'projects.featured';

    public const FEATURED_CACHE_TTL = 1800;

    // Allowed sort keys. Anything else falls back to 'latest'.
    public const SORTS = [
        'latest' => 'Terbaru',
        'oldest' => 'Terlama',
        'title' => 'Judul A-Z',
        'date' => 'Tanggal project',
    ];

    // user_id is not fillable: the owner is set through $user->projects().
    protected $fillable = [
        'category_id',
        'title',
        'short_description',
        'description',
        'status',
        'thumbnail',
        'project_date',
        'is_featured',
        'project_url',
        'repository_url',
    ];

    protected $attributes = [
        'status' => 'draft',
        'is_featured' => false,
    ];

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'project_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (blank($project->slug)) {
                $project->slug = static::uniqueSlug($project->title);
            }
        });

        $flush = fn () => Cache::deleteMultiple([self::FEATURED_CACHE_KEY, 'dashboard.stats']);

        static::saved($flush);
        static::deleted($flush);

        // project_images rows go away through a DB cascade without events, so their files are removed here.
        static::forceDeleting(function (Project $project) {
            $paths = $project->images()->pluck('path')->push($project->thumbnail)->filter()->all();

            Storage::disk('public')->delete($paths);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->orderBy('name');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->orderBy('name');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', ProjectStatus::Published);
    }

    // Admins see every project, regular users only their own.
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->isAdmin()) {
            $query->whereBelongsTo($user);
        }
    }

    public function scopeSearch(Builder $query, mixed $term): void
    {
        if (! is_string($term) || trim($term) === '') {
            return;
        }

        $like = '%'.addcslashes(trim($term), '%_\\').'%';

        // One group so the orWhere calls do not break the other constraints on the query.
        $query->where(fn (Builder $group) => $group
            ->where('title', 'like', $like)
            ->orWhere('short_description', 'like', $like)
            ->orWhere('description', 'like', $like));
    }

    /**
     * @param  array{category?: mixed, technology?: mixed, status?: mixed}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $category = $filters['category'] ?? null;
        $technology = $filters['technology'] ?? null;
        $status = is_string($filters['status'] ?? null) ? ProjectStatus::tryFrom($filters['status']) : null;

        $query
            ->when(is_string($category) && $category !== '', fn (Builder $q) => $q
                ->whereHas('category', fn (Builder $c) => $c->where('slug', $category)))
            ->when(is_string($technology) && $technology !== '', fn (Builder $q) => $q
                ->whereHas('technologies', fn (Builder $t) => $t->where('slug', $technology)))
            ->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    public function scopeSortBy(Builder $query, mixed $sort): void
    {
        $sort = is_string($sort) && array_key_exists($sort, self::SORTS) ? $sort : 'latest';

        // id breaks ties so the order stays stable across pages.
        match ($sort) {
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            'title' => $query->orderBy('title')->orderBy('id'),
            // NULL sorts last in descending order on both MySQL and SQLite.
            'date' => $query->orderByDesc('project_date')->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };
    }

    public static function cachedFeatured(): Collection
    {
        return Cache::remember(self::FEATURED_CACHE_KEY, self::FEATURED_CACHE_TTL, fn () => static::query()
            ->published()
            ->where('is_featured', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get());
    }

    /**
     * @param  array{skills?: list<int>, technologies?: list<int>}  $ids
     */
    public function syncTags(array $ids): void
    {
        $this->skills()->sync($ids['skills'] ?? []);
        $this->technologies()->sync($ids['technologies'] ?? []);
    }

    // The old file is removed only after the new one is stored and saved.
    public function replaceThumbnail(UploadedFile $file): void
    {
        $old = $this->thumbnail;

        $this->thumbnail = $file->store('thumbnails', 'public');
        $this->save();

        if ($old) {
            Storage::disk('public')->delete($old);
        }
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null);
    }

    // Trashed projects count too, so a restored project never collides on its slug.
    protected static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $suffix = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
