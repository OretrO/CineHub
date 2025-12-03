<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(6),
            'content' => fake()->paragraph(3),
            'statut' => fake()->randomElement(['validé', 'en_attente', 'supprimé']),
            'note' => fake()->randomFloat(1, 1, 5),
            'user_id' => User::factory(),
            'film_id' => Film::factory(),
        ];
    }

    /**
     * Indicate that the comment is validated.
     */
    public function validated(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'validé',
        ]);
    }

    /**
     * Indicate that the comment is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'en_attente',
        ]);
    }

    /**
     * Indicate that the comment is deleted.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'supprimé',
        ]);
    }
}

