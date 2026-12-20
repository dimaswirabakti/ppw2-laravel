<?php

use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\Sanctum;

it('menampilkan daftar teknologi untuk tamu, urut nama', function () {
    Technology::factory()->create(['name' => 'Vite', 'slug' => 'vite']);
    Technology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    $this->getJson('/api/v1/technologies')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0', ['name' => 'Laravel', 'slug' => 'laravel'])
        ->assertJsonPath('data.1', ['name' => 'Vite', 'slug' => 'vite']);
});

it('hanya mengirim name dan slug', function () {
    Technology::factory()->create();

    $this->getJson('/api/v1/technologies')->assertJsonStructure(['data' => [['name', 'slug']]])
        ->assertJsonMissingPath('data.0.id')
        ->assertJsonMissingPath('data.0.created_at');
});

it('mengembalikan daftar kosong bila belum ada teknologi', function () {
    $this->getJson('/api/v1/technologies')->assertOk()->assertExactJson(['data' => []]);
});

it('memakai bentuk yang sama dengan teknologi di dalam project', function () {
    $technology = Technology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $project = Project::factory()->published()->create(['category_id' => null]);
    $project->technologies()->attach($technology);

    $this->getJson("/api/v1/projects/{$project->slug}")->assertJsonPath('data.technologies.0', ['name' => 'Laravel', 'slug' => 'laravel']);
    $this->getJson('/api/v1/technologies')->assertJsonPath('data.0', ['name' => 'Laravel', 'slug' => 'laravel']);
});

it('langsung menampilkan teknologi baru karena cache dihapus saat data berubah', function () {
    $this->getJson('/api/v1/technologies')->assertJsonCount(0, 'data');
    expect(Cache::has(Technology::CACHE_KEY))->toBeTrue();

    Technology::factory()->create(['name' => 'Docker', 'slug' => 'docker']);

    $this->getJson('/api/v1/technologies')->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Docker');
});

it('tetap bisa diakses dengan token', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/technologies')->assertOk();
});

it('membatasi 60 permintaan per menit seperti route API lain', function () {
    foreach (range(1, 60) as $i) {
        $this->getJson('/api/v1/technologies')->assertOk();
    }

    $this->getJson('/api/v1/technologies')->assertStatus(429)->assertJsonStructure(['message', 'retry_after']);
});
