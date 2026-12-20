<?php

namespace Database\Factories;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Etudiant> */
class EtudiantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matricule'      => 'ETU-'.fake()->unique()->numerify('2026-####'),
            'nom'            => fake()->lastName(),
            'prenom'         => fake()->firstName(),
            'email'          => fake()->unique()->safeEmail(),
            'telephone'      => '+223 '.fake()->numerify('## ## ## ##'),
            'date_naissance' => fake()->dateTimeBetween('-28 years', '-18 years')->format('Y-m-d'),
            'filiere_id'     => Filiere::factory(),
        ];
    }
}
