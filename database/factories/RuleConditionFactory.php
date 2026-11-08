<?php

namespace Database\Factories;

use App\Enums\FactKey;
use App\Enums\RuleOperator;
use App\Models\Rule;
use App\Models\RuleCondition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RuleCondition>
 */
class RuleConditionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rule_id' => Rule::factory(),
            'fact_key' => FactKey::TotalScore,
            'operator' => RuleOperator::Between,
            'value_min' => 0,
            'value_max' => 20,
        ];
    }
}
