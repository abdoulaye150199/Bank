<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compte>
 */
class CompteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'numeroCompte' => 'SN' . date('Y') . str_pad(fake()->unique()->randomNumber(6), 6, '0', STR_PAD_LEFT),
            'titulaireCompte' => fake()->name(),
            'typeCompte' => fake()->randomElement(['epargne', 'cheque']),
            'solde' => fake()->randomFloat(2, 10000, 1000000),
            'dateCreation' => now(),
            'statutCompte' => fake()->randomElement(['actif', 'bloque']),
            'user_id' => null,
        ];
    }
}
