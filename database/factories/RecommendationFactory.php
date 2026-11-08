<?php

namespace Database\Factories;

use App\Models\Recommendation;
use App\Models\RuleSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recommendation>
 */
class RecommendationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rule_set_id' => RuleSet::factory(),
            'code' => fake()->unique()->lexify('REC-????'),
            'title' => fake()->sentence(3),
            'explanation' => fake()->sentence(),
            'recommendation_text' => fake()->sentence(),
        ];
    }
}
