<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str; // Peut être utile pour des manipulations de chaînes

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Génère un titre de film en utilisant 3 mots aléatoires avec une majuscule au début.
            'titre' => ucfirst($this->faker->words(3, true)),

            // Génère une date aléatoire entre 1980 et aujourd'hui.
            'date_sortie' => $this->faker->dateTimeBetween('-45 years', 'now')->format('Y-m-d'),

            // Génère un paragraphe de 5 phrases pour le synopsis.
            'synopsis' => $this->faker->paragraph(5),

            // Génère une durée en minutes, par exemple entre 1h20 et 3h.
            'duree' => $this->faker->numberBetween(80, 180),

            // Génère une note sous forme de nombre à virgule (float) avec 1 décimale, entre 1.0 et 5.0.
            'note' => $this->faker->randomFloat(1, 1, 5),
        ];
    }
}
