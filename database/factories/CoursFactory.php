<?php

namespace Database\Factories;

use App\Models\Enseignant;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Cours> */
class CoursFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'           => strtoupper(fake()->unique()->bothify('INF###')),
            'intitule'       => ucfirst(fake()->words(3, true)),
            'description'    => fake()->sentence(15),
            'volume_horaire' => fake()->randomElement([20, 30, 40, 45, 60]),
            'filiere_id'     => Filiere::factory(),
            'enseignant_id'  => Enseignant::factory(),
        ];
    }
}
