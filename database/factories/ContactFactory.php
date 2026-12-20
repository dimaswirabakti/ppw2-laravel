<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    private const SUBJECTS = ['Tawaran kerja sama', 'Pertanyaan tentang project', 'Undangan acara', 'Laporan bug', 'Konsultasi', 'Magang'];

    private const MESSAGES = [
        'Halo, saya tertarik bekerja sama untuk pembuatan website. Apakah bisa dibahas lebih lanjut?',
        'Portofolionya rapi. Boleh tahu teknologi yang dipakai untuk project katalog?',
        'Apakah API portofolio ini bisa dipakai untuk aplikasi mobile saya?',
        'Saya menemukan tautan yang rusak di halaman detail project. Mohon dicek kembali.',
        'Apakah ada kesempatan magang untuk mahasiswa semester lima di bidang backend?',
        'Filter kategori kadang menampilkan hasil kosong saat digabung dengan pencarian.',
        'Saya ingin konsultasi soal migrasi aplikasi lama ke Laravel. Kapan ada waktu luang?',
        'Boleh minta CV terbaru dalam format PDF untuk proses rekrutmen kami?',
    ];

    public function definition(): array
    {
        $sentAt = fake()->dateTimeBetween('-30 days');

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'subject' => fake()->boolean(75) ? fake()->randomElement(self::SUBJECTS) : null,
            'message' => fake()->randomElement(self::MESSAGES),
            'is_read' => fake()->boolean(40),
            'created_at' => $sentAt,
            'updated_at' => $sentAt,
        ];
    }
}
