<?php

use App\Jobs\SendContactNotification;
use App\Mail\ContactReceived;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

function contactPayload(array $override = []): array
{
    return array_merge([
        'name' => 'Rina Kartika',
        'email' => 'rina@example.com',
        'subject' => 'Tawaran kerja sama',
        'message' => 'Halo, saya tertarik bekerja sama untuk proyek website.',
    ], $override);
}

it('menyimpan pesan dan mengantrekan notifikasi', function () {
    Queue::fake();

    $this->post('/kontak', contactPayload())->assertRedirect('/kontak')->assertSessionHas('success');

    $contact = Contact::firstWhere('email', 'rina@example.com');
    expect($contact->is_read)->toBeFalse();
    Queue::assertPushed(SendContactNotification::class, fn ($job) => $job->contact->is($contact));
});

it('mengirim email ke alamat notifikasi saat job berjalan', function () {
    Mail::fake();
    config(['mail.contact_to' => 'admin@example.com']);
    $contact = Contact::factory()->create();

    (new SendContactNotification($contact))->handle();

    Mail::assertSent(ContactReceived::class, fn ($mail) => $mail->hasTo('admin@example.com')
        && $mail->hasReplyTo($contact->email));
});

it('memproses job lewat queue sync saat form dikirim', function () {
    Mail::fake();

    $this->post('/kontak', contactPayload());

    Mail::assertSent(ContactReceived::class);
});

it('mencoba ulang job tiga kali dengan jeda bertahap', function () {
    $job = new SendContactNotification(Contact::factory()->make());

    expect($job->tries)->toBe(3)->and($job->backoff)->toBe([10, 60, 300]);
});

it('menolak data kontak tidak valid', function (array $override, string $field) {
    Queue::fake();

    $this->post('/kontak', contactPayload($override))->assertSessionHasErrors($field);

    Queue::assertNothingPushed();
    expect(Contact::count())->toBe(0);
})->with([
    'nama kosong' => [['name' => ''], 'name'],
    'email salah' => [['email' => 'bukan-email'], 'email'],
    'pesan pendek' => [['message' => 'pendek'], 'message'],
]);

it('membatasi pengiriman kontak tiga kali per menit', function () {
    Queue::fake();

    foreach (range(1, 3) as $i) {
        $this->post('/kontak', contactPayload())->assertRedirect('/kontak');
    }

    $this->post('/kontak', contactPayload())->assertStatus(429);
});
