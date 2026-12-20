<?php

use App\Models\User;

it('menolak user biasa dari area admin dengan 403', function (string $url) {
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
})->with(['/admin/skills', '/admin/experiences', '/admin/educations', '/admin/messages']);

it('mengizinkan admin ke area admin', function (string $url) {
    $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
})->with(['/admin/skills', '/admin/experiences', '/admin/educations', '/admin/messages']);

it('menambahkan header keamanan di respons web', function () {
    $this->get('/')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy');
});
