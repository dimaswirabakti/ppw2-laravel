<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    // The organisation names are fictional placeholders carried over from the old project.
    public function run(): void
    {
        $experiences = [
            [
                'company' => 'PT Contoh Teknologi',
                'position' => 'Magang Web Developer',
                'start_date' => '2026-07-01',
                'end_date' => null,
                'description' => 'Membantu membuat halaman admin dan REST API dengan Laravel.',
            ],
            [
                'company' => 'Himpunan Mahasiswa Contoh',
                'position' => 'Staf Divisi Teknologi',
                'start_date' => '2025-10-01',
                'end_date' => '2026-06-30',
                'description' => 'Merawat website himpunan dan membuat form pendaftaran acara.',
            ],
            [
                'company' => 'Studio Contoh Kreatif',
                'position' => 'Desainer Antarmuka Lepas',
                'start_date' => '2025-02-01',
                'end_date' => '2025-08-31',
                'description' => null,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::create($experience);
        }
    }
}
