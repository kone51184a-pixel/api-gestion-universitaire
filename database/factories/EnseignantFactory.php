<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Enseignant> */
class EnseignantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom'        => fake()->lastName(),
            'prenom'     => fake()->firstName(),
            'email'      => fake()->unique()->safeEmail(),
            'specialite' => fake()->randomElement([
                'Génie logiciel', 'Réseaux et télécoms', 'Bases de données', 'Mathématiques',
                'Intelligence artificielle', 'Systèmes d\'exploitation', 'Gestion de projet',
            ]),
            'telephone'  => '+223 '.fake()->numerify('## ## ## ##'),
        ];
    }
}
