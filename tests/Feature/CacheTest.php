<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

it('menyimpan daftar skill di cache dan membacanya tanpa query', function () {
    Skill::factory()->count(3)->create();

    Skill::cachedAll();
    expect(Cache::has(Skill::CACHE_KEY))->toBeTrue();

    DB::enableQueryLog();
    Skill::cachedAll();
    expect(DB::getQueryLog())->toBeEmpty();
});

it('menghapus cache skill saat data berubah', function () {
    $skill = Skill::factory()->create(['name' => 'PHP']);
    Skill::cachedAll();

    $skill->update(['name' => 'PHP 8']);
    expect(Cache::has(Skill::CACHE_KEY))->toBeFalse();
    expect(Skill::cachedAll()->first()->name)->toBe('PHP 8');
});

it('menghapus cache kategori saat data referensi bertambah', function () {
    Category::cachedAll();
    Category::factory()->create();

    expect(Cache::has(Category::CACHE_KEY))->toBeFalse();
});

it('menyimpan proyek unggulan di cache dan membersihkannya saat project berubah', function () {
    $project = Project::factory()->featured()->create();

    expect(Project::cachedFeatured())->toHaveCount(1);
    expect(Cache::has(Project::FEATURED_CACHE_KEY))->toBeTrue();

    $project->update(['is_featured' => false]);
    expect(Cache::has(Project::FEATURED_CACHE_KEY))->toBeFalse();
    expect(Project::cachedFeatured())->toBeEmpty();
});

it('memakai cache statistik dasbor admin dan membersihkannya saat pesan atau project berubah', function () {
    $this->actingAs(User::factory()->admin()->create())->get('/panel')->assertOk();
    expect(Cache::has('dashboard.stats'))->toBeTrue();

    Project::factory()->create();
    expect(Cache::has('dashboard.stats'))->toBeFalse();
});
