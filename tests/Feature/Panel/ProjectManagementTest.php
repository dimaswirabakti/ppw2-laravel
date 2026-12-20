<?php

use App\Enums\ProjectStatus;
use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;

function validProject(array $override = []): array
{
    return array_merge([
        'title' => 'Aplikasi Presensi Kelas',
        'short_description' => 'Presensi dengan kode QR.',
        'description' => 'Aplikasi untuk mencatat kehadiran mahasiswa di kelas.',
    ], $override);
}

describe('otorisasi', function () {
    it('membuat project milik pengguna yang masuk dengan status draft', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/panel/projects', validProject())->assertRedirect();

        $project = Project::firstWhere('title', 'Aplikasi Presensi Kelas');
        expect($project->user_id)->toBe($user->id)
            ->and($project->status)->toBe(ProjectStatus::Draft)
            ->and($project->is_featured)->toBeFalse();
    });

    it('mengabaikan status dan is_featured dari user biasa', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/panel/projects', validProject(['status' => 'published', 'is_featured' => 1]));

        $project = Project::firstWhere('title', 'Aplikasi Presensi Kelas');
        expect($project->status)->toBe(ProjectStatus::Draft)->and($project->is_featured)->toBeFalse();
    });

    it('tidak membiarkan user biasa menerbitkan project miliknya lewat update', function () {
        $user = User::factory()->create();
        $project = Project::factory()->draft()->for($user)->create();

        $this->actingAs($user)->put("/panel/projects/{$project->slug}", validProject(['title' => $project->title, 'status' => 'published', 'is_featured' => 1]));

        expect($project->fresh()->status)->toBe(ProjectStatus::Draft)->and($project->fresh()->is_featured)->toBeFalse();
    });

    it('mengizinkan admin menerbitkan dan menandai unggulan', function () {
        $admin = User::factory()->admin()->create();
        $project = Project::factory()->draft()->create();

        $this->actingAs($admin)->put("/panel/projects/{$project->slug}", validProject([
            'title' => $project->title,
            'status' => 'published',
            'is_featured' => 1,
        ]))->assertRedirect();

        expect($project->fresh()->status)->toBe(ProjectStatus::Published)->and($project->fresh()->is_featured)->toBeTrue();
    });

    it('menolak user mengubah atau menghapus project orang lain', function () {
        $user = User::factory()->create();
        $other = Project::factory()->create();

        $this->actingAs($user)->get("/panel/projects/{$other->slug}/edit")->assertForbidden();
        $this->actingAs($user)->put("/panel/projects/{$other->slug}", validProject())->assertForbidden();
        $this->actingAs($user)->delete("/panel/projects/{$other->slug}")->assertForbidden();
    });

    it('mengizinkan admin mengubah project siapa saja', function () {
        $admin = User::factory()->admin()->create();
        $project = Project::factory()->create();

        $this->actingAs($admin)->get("/panel/projects/{$project->slug}/edit")->assertOk();
    });

    it('menampilkan di daftar panel hanya project milik user', function () {
        $user = User::factory()->create();
        $mine = Project::factory()->for($user)->create();
        $theirs = Project::factory()->create();

        $this->actingAs($user)->get('/panel/projects')->assertSee($mine->title)->assertDontSee($theirs->title);
        $this->actingAs(User::factory()->admin()->create())->get('/panel/projects')->assertSee($mine->title)->assertSee($theirs->title);
    });
});

describe('validasi', function () {
    it('menolak input tidak valid', function (array $override, string $field) {
        $this->actingAs(User::factory()->create())
            ->post('/panel/projects', validProject($override))
            ->assertSessionHasErrors($field);
    })->with([
        'judul kosong' => [['title' => ''], 'title'],
        'judul terlalu pendek' => [['title' => 'abc'], 'title'],
        'deskripsi kosong' => [['description' => ''], 'description'],
        'url tidak valid' => [['project_url' => 'bukan-url'], 'project_url'],
        'kategori tidak ada' => [['category_id' => 999], 'category_id'],
        'skill tidak ada' => [['skills' => [999]], 'skills.0'],
    ]);

    it('menolak judul yang sudah dipakai, termasuk milik project di Trash', function () {
        $user = User::factory()->create();
        $trashed = Project::factory()->create();
        $trashed->delete();

        $this->actingAs($user)->post('/panel/projects', validProject(['title' => $trashed->title]))
            ->assertSessionHasErrors('title');
    });
});

describe('simpan data', function () {
    it('menyimpan kategori, skill, dan teknologi', function () {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $skill = Skill::factory()->create();
        $technology = Technology::factory()->create();

        $this->actingAs($user)->post('/panel/projects', validProject([
            'category_id' => $category->id,
            'skills' => [$skill->id],
            'technologies' => [$technology->id],
        ]))->assertRedirect();

        $project = Project::firstWhere('title', 'Aplikasi Presensi Kelas');
        expect($project->category_id)->toBe($category->id)
            ->and($project->skills->pluck('id')->all())->toBe([$skill->id])
            ->and($project->technologies->pluck('id')->all())->toBe([$technology->id]);
    });

    it('membuat slug unik dan tidak mengubahnya saat judul diganti', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/panel/projects', validProject());
        $first = Project::firstWhere('title', 'Aplikasi Presensi Kelas');

        $this->actingAs($user)->put("/panel/projects/{$first->slug}", validProject(['title' => 'Judul Sudah Diganti']));

        expect($first->fresh()->slug)->toBe($first->slug)->and($first->fresh()->title)->toBe('Judul Sudah Diganti');
    });
});

describe('trash', function () {
    it('memindahkan project ke Trash, memulihkan, lalu menghapus permanen', function () {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();

        $this->actingAs($user)->delete("/panel/projects/{$project->slug}")->assertRedirect('/panel/projects');
        $this->assertSoftDeleted($project);
        $this->actingAs($user)->get('/panel/trashed-projects')->assertSee($project->title);

        $this->actingAs($user)->put("/panel/trashed-projects/{$project->slug}")->assertRedirect();
        expect($project->fresh()->trashed())->toBeFalse();

        $project->delete();
        $this->actingAs($user)->delete("/panel/trashed-projects/{$project->slug}")->assertRedirect();
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    });

    it('melarang user memulihkan atau menghapus permanen milik orang lain', function () {
        $user = User::factory()->create();
        $other = Project::factory()->create();
        $other->delete();

        $this->actingAs($user)->put("/panel/trashed-projects/{$other->slug}")->assertForbidden();
        $this->actingAs($user)->delete("/panel/trashed-projects/{$other->slug}")->assertForbidden();
    });

    it('menampilkan semua project di Trash untuk admin, lengkap dengan pemiliknya', function () {
        $project = Project::factory()->create();
        $project->delete();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/panel/trashed-projects')
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee($project->user->name);
    });

    it('tidak menampilkan project di Trash ke publik', function () {
        $project = Project::factory()->published()->create();
        $project->delete();

        $this->get('/proyek')->assertDontSee($project->title);
        $this->get(route('projects.show', $project))->assertNotFound();
    });
});
