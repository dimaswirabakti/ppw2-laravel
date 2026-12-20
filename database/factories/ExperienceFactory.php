<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-3 years', '-6 months');

        return [
            'company' => fake()->company(),
            'position' => fake()->randomElement(['Magang Web Developer', 'Staf Divisi Teknologi', 'Desainer Antarmuka Lepas']),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => fake()->boolean(70) ? (clone $start)->modify('+5 months')->format('Y-m-d') : null,
            'description' => 'Membantu membuat halaman admin dan REST API dengan Laravel.',
        ];
    }
}
