<?php

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;

it('menampilkan lima kartu admin dengan angka yang benar', function () {
    Category::factory()->count(2)->create();
    Technology::factory()->count(3)->create();
    Project::factory()->count(4)->create(['category_id' => null]);
    Project::factory()->create(['category_id' => null, 'title' => 'Katalog Terbaru', 'created_at' => now()->addDay()]);
    Contact::factory()->count(2)->create(['is_read' => false]);
    Contact::factory()->create(['is_read' => true]);

    $this->actingAs(User::factory()->admin()->create())
        ->get('/panel')
        ->assertOk()
        ->assertSeeInOrder(['Total project', '5', 'Total kategori', '2', 'Total teknologi', '3', 'Project terbaru', 'Katalog Terbaru', 'Pesan belum dibaca', '2']);
});

it('memperbarui angka setelah data berubah', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->get('/panel')->assertOk()->assertSee('Belum ada project.');

    Category::factory()->create();
    Technology::factory()->create();
    $contact = Contact::factory()->create(['is_read' => false]);
    $project = Project::factory()->create(['category_id' => null, 'title' => 'Katalog Baru']);

    $this->get('/panel')->assertSeeInOrder(['Total project', '1', 'Total kategori', '1', 'Total teknologi', '1', 'Katalog Baru', 'Pesan belum dibaca', '1']);

    $contact->update(['is_read' => true]);
    $project->delete();
    Category::query()->delete();

    $this->get('/panel')
        ->assertSeeInOrder(['Total project', '0', 'Total kategori', '0', 'Pesan belum dibaca', '0'])
        ->assertSee('Belum ada project.');
});

it('menampilkan tiga kartu project milik user biasa', function () {
    $user = User::factory()->create();
    Project::factory()->published()->create(['user_id' => $user->id, 'category_id' => null]);
    Project::factory()->draft()->create(['user_id' => $user->id, 'category_id' => null]);
    Project::factory()->create(['category_id' => null]);

    $this->actingAs($user)
        ->get('/panel')
        ->assertOk()
        ->assertSeeInOrder(['Total project', '2', 'Terbit', '1', 'Draft', '1'])
        ->assertDontSee('Total kategori')
        ->assertDontSee('Pesan belum dibaca');
});
