<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    private const KINDS = ['Aplikasi', 'Sistem', 'Dashboard', 'Platform', 'Website', 'Portal', 'Layanan', 'Katalog'];

    private const DOMAINS = [
        'Presensi Mahasiswa',
        'Peminjaman Perpustakaan',
        'Inventaris Laboratorium',
        'Pengaduan Warga',
        'Donasi Bencana',
        'Monitoring Tanaman',
        'Arsip Surat Digital',
        'Penjadwalan Ruang',
        'Pendaftaran Lomba',
        'Rekap Keuangan Organisasi',
        'Reservasi Lapangan',
        'Pemesanan Katering',
    ];

    private const FOCUSES = [
        'autentikasi berbasis peran',
        'laporan yang bisa diekspor',
        'notifikasi otomatis',
        'pencarian dan filter lanjutan',
        'tampilan yang nyaman di perangkat mobile',
        'riwayat perubahan data',
    ];

    public function definition(): array
    {
        $title = fake()->unique()->randomElement($this->titles());
        $focus = fake()->randomElement(self::FOCUSES);
        $slug = Str::slug($title);
        $createdAt = fake()->dateTimeBetween('-4 months');

        return [
            'user_id' => User::factory(),
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'title' => $title,
            'short_description' => "{$title} dengan {$focus}.",
            'description' => "{$title} dibangun sebagai studi kasus pemrograman web dengan fokus pada {$focus}. "
                .'Data disimpan di database relasional dan tampilan dibuat responsif. '
                .'Pengujian dilakukan lewat feature test sebelum dipakai.',
            'status' => fake()->boolean(70) ? ProjectStatus::Published : ProjectStatus::Draft,
            'project_date' => fake()->boolean(90) ? fake()->dateTimeBetween('-2 years')->format('Y-m-d') : null,
            'is_featured' => false,
            'project_url' => fake()->boolean() ? "https://example.com/demo/{$slug}" : null,
            'repository_url' => fake()->boolean() ? "https://example.com/repo/{$slug}" : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => ProjectStatus::Published]);
    }

    public function draft(): static
    {
        return $this->state(['status' => ProjectStatus::Draft]);
    }

    public function featured(): static
    {
        return $this->published()->state(['is_featured' => true]);
    }

    /**
     * @return list<string>
     */
    private function titles(): array
    {
        $titles = [];

        foreach (self::KINDS as $kind) {
            foreach (self::DOMAINS as $domain) {
                $titles[] = "{$kind} {$domain}";
            }
        }

        return $titles;
    }
}
