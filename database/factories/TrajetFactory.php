<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trajet>
 */
class TrajetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date_time_depart' => $this->faker->dateTimeBetween('+1 days', '+1 month'),
            'date_time_arrivee' => $this->faker->dateTimeBetween('+1 days', '+1 month'),
            'campus_depart_id' => \App\Models\Campus::factory(),
            'campus_arrivee_id' => \App\Models\Campus::factory(),
            'voiture_id' => \App\Models\Voiture::factory(),
        ];
    }
}
