<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\User;

describe('otorisasi', function () {
    it('menolak user biasa dari semua halaman kategori dengan 403', function () {
        $category = Category::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get('/admin/categories')->assertForbidden();
        $this->get('/admin/categories/create')->assertForbidden();
        $this->post('/admin/categories', ['name' => 'Baru'])->assertForbidden();
        $this->get("/admin/categories/{$category->id}/edit")->assertForbidden();
        $this->put("/admin/categories/{$category->id}", ['name' => 'Ubah'])->assertForbidden();
        $this->delete("/admin/categories/{$category->id}")->assertForbidden();

        expect($category->fresh()->name)->toBe($category->name);
    });

    it('mengalihkan tamu ke halaman masuk', function () {
        $this->get('/admin/categories')->assertRedirect('/masuk');
    });
});

describe('CRUD oleh admin', function () {
    beforeEach(fn () => $this->actingAs(User::factory()->admin()->create()));

    it('menampilkan daftar dengan jumlah project', function () {
        $category = Category::factory()->create(['name' => 'Kategori Uji']);
        Project::factory()->count(2)->create(['category_id' => $category->id]);

        $this->get('/admin/categories')->assertOk()->assertSee('Kategori Uji')->assertSeeInOrder(['Kategori Uji', '2']);
    });

    it('membuat kategori dengan slug otomatis dan unik', function () {
        $this->post('/admin/categories', ['name' => 'Pemrograman Web'])->assertRedirect('/admin/categories');
        expect(Category::firstWhere('name', 'Pemrograman Web')->slug)->toBe('pemrograman-web');

        $this->post('/admin/categories', ['name' => 'Pemrograman  Web!'])->assertRedirect();
        expect(Category::firstWhere('name', 'Pemrograman  Web!')->slug)->toBe('pemrograman-web-2');
    });

    it('menolak nama kosong atau ganda', function () {
        Category::factory()->create(['name' => 'Web']);

        $this->post('/admin/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/admin/categories', ['name' => 'Web'])->assertSessionHasErrors('name');
    });

    it('mengubah nama tanpa mengubah slug', function () {
        $category = Category::factory()->create(['name' => 'Web', 'slug' => 'web']);

        $this->get("/admin/categories/{$category->id}/edit")->assertOk();
        $this->put("/admin/categories/{$category->id}", ['name' => 'Aplikasi Web'])->assertRedirect('/admin/categories');

        expect($category->fresh())->name->toBe('Aplikasi Web')->slug->toBe('web');
    });

    it('mengizinkan nama yang sama saat memperbarui diri sendiri', function () {
        $category = Category::factory()->create(['name' => 'Web']);

        $this->put("/admin/categories/{$category->id}", ['name' => 'Web'])->assertSessionHasNoErrors();
    });

    it('menghapus kategori dan mengosongkan kategori project yang memakainya', function () {
        $category = Category::factory()->create();
        $project = Project::factory()->published()->create(['category_id' => $category->id]);

        $this->delete("/admin/categories/{$category->id}")->assertRedirect('/admin/categories');

        $this->assertModelMissing($category);
        expect($project->fresh()->category_id)->toBeNull()->and($project->fresh()->trashed())->toBeFalse();
    });
});

describe('perubahan nama langsung terlihat', function () {
    beforeEach(function () {
        $this->category = Category::factory()->create(['name' => 'Nama Lama', 'slug' => 'nama-lama']);
        $this->project = Project::factory()->featured()->create(['category_id' => $this->category->id]);
        $this->actingAs(User::factory()->admin()->create());
    });

    it('tampil di daftar, filter, detail publik, beranda, dan API', function () {
        // Warm every cache first so a missing flush would show the old name.
        $this->get('/')->assertSee('Nama Lama');
        $this->get('/proyek')->assertSee('Nama Lama');
        $this->getJson('/api/v1/categories')->assertJsonPath('data.0.name', 'Nama Lama');

        $this->put("/admin/categories/{$this->category->id}", ['name' => 'Nama Baru']);

        foreach (['/', '/proyek', '/proyek?category=nama-lama', route('projects.show', $this->project)] as $url) {
            $this->get($url)->assertOk()->assertSee('Nama Baru')->assertDontSee('Nama Lama');
        }

        $this->getJson('/api/v1/categories')->assertJsonPath('data.0.name', 'Nama Baru')->assertJsonPath('data.0.slug', 'nama-lama');
        $this->getJson("/api/v1/projects/{$this->project->slug}")->assertJsonPath('data.category.name', 'Nama Baru');
    });

    it('tidak menampilkan nama lama di beranda setelah kategori dihapus', function () {
        $this->get('/')->assertSee('Nama Lama');

        $this->delete("/admin/categories/{$this->category->id}");

        $this->get('/')->assertOk()->assertSee($this->project->title)->assertDontSee('Nama Lama');
        $this->get('/proyek')->assertDontSee('Nama Lama');
        $this->getJson('/api/v1/categories')->assertJsonCount(0, 'data');
    });
});

it('menyediakan API categories untuk tamu', function () {
    Category::factory()->create(['name' => 'Web', 'slug' => 'web']);
    Category::factory()->create(['name' => 'Data', 'slug' => 'data']);

    $this->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.name', 'Data')
        ->assertJsonStructure(['data' => [['name', 'slug']]]);
});
