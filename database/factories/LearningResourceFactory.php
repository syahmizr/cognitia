<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Enums\ResourceCategory;
use App\Models\LearningResource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LearningResource>
 */
class LearningResourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'category' => ResourceCategory::ChildDevelopment,
            'title' => ['en' => $title, 'ms' => $title],
            'description' => ['en' => fake()->sentence(), 'ms' => fake()->sentence()],
            'publisher' => 'Example Publisher',
            'url' => 'https://example.org/'.fake()->slug(),
            'language' => 'en',
            'verified_on' => now()->toDateString(),
            'status' => ContentStatus::Published,
        ];
    }

    /**
     * A draft that families cannot see yet.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => ContentStatus::Draft]);
    }
}
