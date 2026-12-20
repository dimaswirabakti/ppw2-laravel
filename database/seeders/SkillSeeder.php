<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Pemrograman Web',
            'Desain Basis Data',
            'Desain Antarmuka',
            'Version Control',
            'Pengujian Perangkat Lunak',
        ];

        foreach ($names as $name) {
            Skill::create(['name' => $name]);
        }
    }
}
