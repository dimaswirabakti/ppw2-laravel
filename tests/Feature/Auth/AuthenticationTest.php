<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

describe('masuk dan keluar', function () {
    it('masuk dengan kredensial benar', function () {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect('/panel');

        $this->assertAuthenticatedAs($user);
    });

    it('menolak password salah', function () {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    });

    it('membatasi percobaan masuk menjadi lima kali per menit', function () {
        $user = User::factory()->create();

        foreach (range(1, 5) as $i) {
            $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        }

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password123'])->assertStatus(429);
    });

    it('keluar dan mengakhiri sesi', function () {
        $this->actingAs(User::factory()->create())
            ->post('/keluar')
            ->assertRedirect('/');

        $this->assertGuest();
    });

    it('mengalihkan pengguna yang sudah masuk dari halaman masuk', function () {
        $this->actingAs(User::factory()->create())->get('/masuk')->assertRedirect('/panel');
    });
});

describe('daftar', function () {
    it('membuat akun dengan peran user, masuk otomatis, dan membuka panel', function () {
        $this->get('/daftar')->assertOk();

        $this->post('/daftar', [
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/panel');

        $user = User::firstWhere('email', 'rina@example.com');
        expect($user->role)->toBe(Role::User);
        $this->assertAuthenticatedAs($user);
        $this->get('/panel')->assertOk();
    });

    it('mengabaikan role yang dikirim lewat form', function () {
        $this->post('/daftar', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect('/panel');

        expect(User::firstWhere('email', 'penyusup@example.com')->role)->toBe(Role::User);
        $this->get('/admin/skills')->assertForbidden();
    });

    it('memperbarui id sesi setelah daftar', function () {
        $this->get('/daftar');
        $before = session()->getId();

        $this->post('/daftar', [
            'name' => 'Sesi Baru',
            'email' => 'sesi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        expect(session()->getId())->not->toBe($before);
    });

    it('menolak data tidak valid', function (array $override, string $field) {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->post('/daftar', array_merge([
            'name' => 'Nama',
            'email' => 'baru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override))->assertSessionHasErrors($field);

        $this->assertGuest();
    })->with([
        'email sudah dipakai' => [['email' => 'ada@example.com'], 'email'],
        'password pendek' => [['password' => 'a1', 'password_confirmation' => 'a1'], 'password'],
        'tanpa angka' => [['password' => 'hurufsaja', 'password_confirmation' => 'hurufsaja'], 'password'],
        'konfirmasi beda' => [['password_confirmation' => 'lain12345'], 'password'],
        'nama kosong' => [['name' => ''], 'name'],
    ]);

    it('membatasi pendaftaran menjadi lima kali per menit per IP', function () {
        foreach (range(1, 5) as $i) {
            $this->post('/daftar', ['name' => ''])->assertSessionHasErrors('name');
        }

        $this->post('/daftar', ['name' => ''])->assertStatus(429);
    });

    it('memakai limiter bernama register', function () {
        expect(RateLimiter::limiter('register'))->not->toBeNull();
    });
});

describe('profil', function () {
    it('mengubah nama dan email', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/panel/profile', ['name' => 'Nama Baru', 'email' => 'baru@example.com'])
            ->assertRedirect('/panel/profile');

        expect($user->fresh())->name->toBe('Nama Baru')->email->toBe('baru@example.com');
    });

    it('mengganti password hanya dengan password lama yang benar', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/panel/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'salah',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/panel/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'password123',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasNoErrors();

        expect(Hash::check('baru12345', $user->fresh()->password))->toBeTrue();
    });
});
