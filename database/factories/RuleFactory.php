<?php

namespace Database\Factories;

use App\Enums\RiskLevel;
use App\Enums\RuleStage;
use App\Enums\ScreeningOutcome;
use App\Models\Recommendation;
use App\Models\Rule;
use App\Models\RuleSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rule>
 */
class RuleFactory extends Factory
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
            'code' => fake()->unique()->lexify('R-????'),
            'name' => fake()->sentence(3),
            'stage' => RuleStage::Screening,
            'priority' => 100,
            'concludes_risk_level' => RiskLevel::Low,
            'concludes_outcome' => ScreeningOutcome::NoFurtherAction,
            'recommendation_id' => fn (array $attributes) => Recommendation::factory()->create(['rule_set_id' => $attributes['rule_set_id']])->id,
            'explanation' => fake()->sentence(),
            'source_reference' => null,
        ];
    }
}
