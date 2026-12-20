<?php

use App\Models\Project;
use App\Models\User;

function projectForm(array $override = []): array
{
    return array_merge([
        'title' => 'Katalog Buku Kampus',
        'short_description' => 'Daftar buku per fakultas.',
        'description' => 'Katalog sederhana untuk mencari buku di perpustakaan kampus.',
    ], $override);
}

it('menyimpan project_date dari form panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/panel/projects', projectForm(['project_date' => '2026-03-15']))
        ->assertRedirect();

    expect(Project::firstWhere('title', 'Katalog Buku Kampus')->project_date->toDateString())->toBe('2026-03-15');
});

it('mengubah project_date lewat form edit', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id, 'project_date' => '2025-01-10']);

    $this->actingAs($user)->get("/panel/projects/{$project->slug}/edit")->assertSee('value="2025-01-10"', false);

    $this->actingAs($user)
        ->put("/panel/projects/{$project->slug}", projectForm(['title' => $project->title, 'project_date' => '2026-05-02']))
        ->assertRedirect();

    expect($project->fresh()->project_date->toDateString())->toBe('2026-05-02');
});

it('menampilkan project_date di daftar dan detail publik dalam bahasa Indonesia', function () {
    $project = Project::factory()->published()->create(['category_id' => null, 'project_date' => '2026-12-05']);

    $this->get('/proyek')->assertOk()->assertSee('Des 2026');
    $this->get("/proyek/{$project->slug}")->assertOk()->assertSee('5 Desember 2026')->assertDontSee('December');
});

it('tetap menyimpan project tanpa project_date', function () {
    $this->actingAs(User::factory()->create())
        ->post('/panel/projects', projectForm())
        ->assertRedirect();

    expect(Project::firstWhere('title', 'Katalog Buku Kampus')->project_date)->toBeNull();
});

it('menolak project_date yang bukan tanggal', function () {
    $this->actingAs(User::factory()->create())
        ->from('/panel/projects/create')
        ->post('/panel/projects', projectForm(['project_date' => 'kemarin sore']))
        ->assertRedirect('/panel/projects/create')
        ->assertSessionHasErrors(['project_date' => 'Tanggal project bukan tanggal yang valid.']);

    expect(Project::where('title', 'Katalog Buku Kampus')->exists())->toBeFalse();
});

it('menampilkan pesan kesalahan project_date di form', function () {
    $this->actingAs(User::factory()->create())
        ->followingRedirects()
        ->from('/panel/projects/create')
        ->post('/panel/projects', projectForm(['project_date' => '31-31-2026']))
        ->assertSee('Tanggal project bukan tanggal yang valid.');
});

it('menyertakan project_date di API resource', function () {
    $project = Project::factory()->published()->create(['category_id' => null, 'project_date' => '2026-03-15']);

    $this->getJson("/api/v1/projects/{$project->slug}")->assertOk()->assertJsonPath('data.project_date', '2026-03-15');
    $this->getJson('/api/v1/projects')->assertJsonPath('data.0.project_date', '2026-03-15');
});

it('menolak project_date tidak valid lewat API', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/projects', projectForm(['project_date' => 'bukan-tanggal']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('project_date');
});
