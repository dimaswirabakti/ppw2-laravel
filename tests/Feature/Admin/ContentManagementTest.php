<?php

use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\User;

beforeEach(fn () => $this->actingAs(User::factory()->admin()->create()));

it('mengubah nama skill dan menolak nama ganda', function () {
    $skill = Skill::factory()->create(['name' => 'PHP']);
    Skill::factory()->create(['name' => 'Laravel']);

    $this->get("/admin/skills/{$skill->id}/edit")->assertOk();
    $this->put("/admin/skills/{$skill->id}", ['name' => 'Laravel'])->assertSessionHasErrors('name');
    $this->put("/admin/skills/{$skill->id}", ['name' => 'PHP 8'])->assertRedirect('/admin/skills');

    expect($skill->fresh()->name)->toBe('PHP 8');
});

it('tidak menyediakan rute tambah atau hapus skill', function () {
    $skill = Skill::factory()->create();

    $this->post('/admin/skills', ['name' => 'Baru'])->assertStatus(405);
    $this->delete("/admin/skills/{$skill->id}")->assertStatus(405);
});

it('mengelola pengalaman', function () {
    $this->post('/admin/experiences', [
        'company' => 'PT Contoh', 'position' => 'Magang', 'start_date' => '2026-01-01',
    ])->assertRedirect('/admin/experiences');

    $experience = Experience::firstWhere('company', 'PT Contoh');
    $this->put("/admin/experiences/{$experience->id}", [
        'company' => 'PT Contoh', 'position' => 'Staf', 'start_date' => '2026-01-01', 'end_date' => '2026-06-01',
    ])->assertRedirect();
    expect($experience->fresh()->position)->toBe('Staf');

    $this->get('/admin/experiences')->assertSee('Staf');
    $this->delete("/admin/experiences/{$experience->id}")->assertRedirect();
    $this->assertModelMissing($experience);
});

it('menolak tanggal selesai sebelum tanggal mulai', function () {
    $this->post('/admin/experiences', [
        'company' => 'PT Contoh', 'position' => 'Magang', 'start_date' => '2026-06-01', 'end_date' => '2026-01-01',
    ])->assertSessionHasErrors('end_date');
});

it('mengelola pendidikan', function () {
    $this->post('/admin/educations', [
        'institution' => 'SMA Contoh', 'degree' => 'SMA', 'start_year' => 2020, 'end_year' => 2023,
    ])->assertRedirect('/admin/educations');

    $education = Education::firstWhere('institution', 'SMA Contoh');
    $this->put("/admin/educations/{$education->id}", [
        'institution' => 'SMA Contoh 2', 'degree' => 'SMA', 'start_year' => 2020,
    ])->assertRedirect();
    expect($education->fresh()->institution)->toBe('SMA Contoh 2');

    $this->post('/admin/educations', ['institution' => 'X', 'degree' => 'D4', 'start_year' => 2024, 'end_year' => 2020])
        ->assertSessionHasErrors('end_year');

    $this->delete("/admin/educations/{$education->id}")->assertRedirect();
    $this->assertModelMissing($education);
});

describe('pesan masuk', function () {
    it('menandai pesan dibaca saat dibuka dan bisa disaring', function () {
        $message = Contact::factory()->create(['is_read' => false, 'subject' => 'Subjek Uji']);
        $read = Contact::factory()->create(['is_read' => true, 'subject' => 'Sudah Dibaca']);

        $this->get('/admin/messages?status=unread')->assertSee('Subjek Uji')->assertDontSee('Sudah Dibaca');

        $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee($message->message);
        expect($message->fresh()->is_read)->toBeTrue();
    });

    it('mencari pesan dan menghapusnya', function () {
        $message = Contact::factory()->create(['name' => 'Pengirim Khusus']);
        Contact::factory()->create(['name' => 'Orang Lain']);

        $this->get('/admin/messages?search=Khusus')->assertSee('Pengirim Khusus')->assertDontSee('Orang Lain');

        $this->delete("/admin/messages/{$message->id}")->assertRedirect('/admin/messages');
        $this->assertModelMissing($message);
    });

    it('tidak bisa dibuka user biasa', function () {
        $message = Contact::factory()->create();

        $this->actingAs(User::factory()->create())->get("/admin/messages/{$message->id}")->assertForbidden();
    });
});
