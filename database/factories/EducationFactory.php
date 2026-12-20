<?php

namespace Database\Factories;

use App\Models\Education;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Education>
 */
class EducationFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->numberBetween(2015, 2024);

        return [
            'institution' => 'SMA Negeri '.fake()->numberBetween(1, 20).' '.fake()->city(),
            'degree' => 'SMA',
            'major' => fake()->randomElement(['IPA', 'IPS']),
            'start_year' => $start,
            'end_year' => $start + 3,
        ];
    }
}
