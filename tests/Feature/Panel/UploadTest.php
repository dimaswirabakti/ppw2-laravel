<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create();
    $this->project = Project::factory()->for($this->user)->create();
});

function projectPayload(Project $project, array $extra = []): array
{
    return array_merge([
        'title' => $project->title,
        'description' => 'Deskripsi project yang cukup panjang.',
    ], $extra);
}

describe('thumbnail', function () {
    it('menyimpan thumbnail ke disk public', function () {
        $file = UploadedFile::fake()->image('cover.jpg', 800, 600);

        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}", projectPayload($this->project, ['thumbnail' => $file]))
            ->assertSessionHasNoErrors();

        $path = $this->project->fresh()->thumbnail;
        expect($path)->toStartWith('thumbnails/');
        Storage::disk('public')->assertExists($path);
    });

    it('menghapus thumbnail lama saat diganti', function () {
        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}", projectPayload($this->project, ['thumbnail' => UploadedFile::fake()->image('a.jpg', 800, 600)]));
        $old = $this->project->fresh()->thumbnail;

        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}", projectPayload($this->project, ['thumbnail' => UploadedFile::fake()->image('b.png', 800, 600)]));

        $new = $this->project->fresh()->thumbnail;
        expect($new)->not->toBe($old);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
    });

    it('menolak file yang bukan gambar, terlalu besar, atau terlalu kecil', function (UploadedFile $file) {
        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}", projectPayload($this->project, ['thumbnail' => $file]))
            ->assertSessionHasErrors('thumbnail');

        expect($this->project->fresh()->thumbnail)->toBeNull();
    })->with([
        'pdf' => fn () => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        'skrip php' => fn () => UploadedFile::fake()->create('shell.php', 10, 'text/x-php'),
        'terlalu besar' => fn () => UploadedFile::fake()->image('besar.jpg', 800, 600)->size(3000),
        'dimensi kecil' => fn () => UploadedFile::fake()->image('kecil.jpg', 100, 100),
    ]);

    it('menghapus file saat project dihapus permanen', function () {
        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}", projectPayload($this->project, ['thumbnail' => UploadedFile::fake()->image('a.jpg', 800, 600)]));
        $path = $this->project->fresh()->thumbnail;

        $project = $this->project->fresh();
        $project->delete();
        Storage::disk('public')->assertExists($path);

        $project->forceDelete();
        Storage::disk('public')->assertMissing($path);
    });
});

describe('galeri', function () {
    it('mengunggah beberapa gambar sekaligus', function () {
        $this->actingAs($this->user)->post("/panel/projects/{$this->project->slug}/images", [
            'images' => [UploadedFile::fake()->image('1.jpg', 1000, 700), UploadedFile::fake()->image('2.png', 1000, 700)],
            'caption' => 'Halaman utama',
        ])->assertSessionHasNoErrors();

        expect($this->project->images)->toHaveCount(2);
        $this->project->images->each(fn ($image) => Storage::disk('public')->assertExists($image->path));
        expect($this->project->images->pluck('sort_order')->all())->toBe([1, 2]);
    });

    it('membatasi galeri sepuluh gambar', function () {
        foreach (range(1, 9) as $i) {
            $this->project->images()->create(['path' => "gallery/x{$i}.jpg", 'sort_order' => $i]);
        }

        $this->actingAs($this->user)->post("/panel/projects/{$this->project->slug}/images", [
            'images' => [UploadedFile::fake()->image('1.jpg', 1000, 700), UploadedFile::fake()->image('2.jpg', 1000, 700)],
        ])->assertSessionHasErrors('images');

        expect($this->project->images()->count())->toBe(9);
    });

    it('menolak gambar tidak valid', function () {
        $this->actingAs($this->user)->post("/panel/projects/{$this->project->slug}/images", [
            'images' => [UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('images.0');
    });

    it('mengubah keterangan dan menghapus gambar beserta filenya', function () {
        $this->actingAs($this->user)->post("/panel/projects/{$this->project->slug}/images", [
            'images' => [UploadedFile::fake()->image('1.jpg', 1000, 700)],
        ]);
        $image = $this->project->images()->first();

        $this->actingAs($this->user)->put("/panel/projects/{$this->project->slug}/images/{$image->id}", ['caption' => 'Keterangan baru'])
            ->assertSessionHasNoErrors();
        expect($image->fresh()->caption)->toBe('Keterangan baru');

        $this->actingAs($this->user)->delete("/panel/projects/{$this->project->slug}/images/{$image->id}");
        $this->assertModelMissing($image);
        Storage::disk('public')->assertMissing($image->path);
    });

    it('menolak user lain mengunggah ke project yang bukan miliknya', function () {
        $this->actingAs(User::factory()->create())->post("/panel/projects/{$this->project->slug}/images", [
            'images' => [UploadedFile::fake()->image('1.jpg', 1000, 700)],
        ])->assertForbidden();
    });

    it('tidak menghapus gambar milik project lain lewat URL project sendiri', function () {
        $otherProject = Project::factory()->for($this->user)->create();
        $image = $otherProject->images()->create(['path' => 'gallery/o.jpg', 'sort_order' => 1]);

        $this->actingAs($this->user)->delete("/panel/projects/{$this->project->slug}/images/{$image->id}")->assertNotFound();
        $this->assertModelExists($image);
    });
});
