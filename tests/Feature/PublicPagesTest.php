<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;

it('menampilkan halaman publik untuk tamu', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/proyek', '/tentang', '/kontak', '/masuk', '/daftar']);

it('menyembunyikan project draft dari publik', function () {
    $draft = Project::factory()->draft()->create();

    $this->get('/proyek')->assertDontSee($draft->title);
    $this->get(route('projects.show', $draft))->assertNotFound();
});

it('menampilkan project terbit beserta detailnya', function () {
    $project = Project::factory()->published()->create();

    $this->get('/proyek')->assertSee($project->title);
    $this->get(route('projects.show', $project))->assertOk()->assertSee($project->title);
});

it('mengalihkan tamu dari panel dan admin ke halaman masuk', function (string $url) {
    $this->get($url)->assertRedirect('/masuk');
})->with(['/panel', '/panel/projects', '/panel/profile', '/admin/skills']);

it('menampilkan tautan daftar hanya di halaman masuk', function () {
    $this->get('/masuk')->assertSee(route('register'));
    $this->get('/')->assertDontSee(route('register'));
    $this->get('/proyek')->assertDontSee(route('register'));
});

it('menampilkan halaman 404 dengan tampilan sendiri', function () {
    $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
});

describe('cari, saring, urutkan', function () {
    it('mencari di judul dan deskripsi', function () {
        $cocok = Project::factory()->published()->create(['title' => 'Aplikasi Rahasia Unik']);
        $lain = Project::factory()->published()->create(['title' => 'Portal Biasa Saja']);

        $this->get('/proyek?search=Rahasia')
            ->assertSee($cocok->title)
            ->assertDontSee($lain->title);
    });

    it('menyaring berdasarkan kategori dan teknologi', function () {
        $web = Category::factory()->create(['name' => 'Web', 'slug' => 'web']);
        $mobile = Category::factory()->create(['name' => 'Mobile', 'slug' => 'mobile']);
        $laravel = Technology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

        $a = Project::factory()->published()->create(['category_id' => $web->id]);
        $b = Project::factory()->published()->create(['category_id' => $mobile->id]);
        $a->technologies()->attach($laravel);

        $this->get('/proyek?category=web')->assertSee($a->title)->assertDontSee($b->title);
        $this->get('/proyek?technology=laravel')->assertSee($a->title)->assertDontSee($b->title);
    });

    it('mengurutkan sesuai daftar yang diizinkan', function () {
        Project::factory()->published()->create(['title' => 'Bbb Project']);
        Project::factory()->published()->create(['title' => 'Aaa Project']);

        $this->get('/proyek?sort=title')->assertSeeInOrder(['Aaa Project', 'Bbb Project']);
    });

    it('memakai urutan bawaan bila kunci sort tidak dikenal', function (string $sort) {
        Project::factory()->published()->create();

        $this->get('/proyek?sort='.urlencode($sort))->assertOk();
    })->with(['created_at; DROP TABLE projects', 'password', '../../etc', '']);

    it('membagi hasil per sembilan dan menjaga query string', function () {
        Project::factory()->published()->count(12)->create();

        $response = $this->get('/proyek?sort=title');

        expect(substr_count($response->getContent(), '<article'))->toBe(9);
        $response->assertSee('sort=title&amp;page=2', false);
        $this->get('/proyek?page=2')->assertOk();
    });
});
