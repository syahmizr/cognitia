<?php

namespace Database\Factories;

use App\Models\ObservationPrompt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ObservationPrompt>
 */
class ObservationPromptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'area' => fake()->words(2, true),
            'prompt' => fake()->sentence().'?',
            'help_text' => null,
            'sort_order' => fake()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the prompt is no longer offered.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
