<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    // "SMA Contoh" is a fictional placeholder carried over from the old project.
    public function run(): void
    {
        $educations = [
            [
                'institution' => 'Universitas Gadjah Mada',
                'degree' => 'D4',
                'major' => 'Teknik Rekayasa Perangkat Lunak',
                'start_year' => 2025,
                'end_year' => null,
            ],
            [
                'institution' => 'SMA Contoh',
                'degree' => 'SMA',
                'major' => 'IPA',
                'start_year' => 2022,
                'end_year' => 2025,
            ],
        ];

        foreach ($educations as $education) {
            Education::create($education);
        }
    }
}
