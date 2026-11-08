<?php

namespace Database\Factories;

use App\Enums\VersionStatus;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Support\Mchat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RuleSet>
 */
class RuleSetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'instrument_code' => InstrumentVersion::MCHAT_R,
            'name' => 'M-CHAT-R/F scoring algorithm',
            'version_label' => fake()->unique()->bothify('test-v##??'),
            'source_reference' => null,
            'status' => VersionStatus::Draft,
        ];
    }

    /**
     * Indicate that the rule set is the active one.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VersionStatus::Active,
            'activated_at' => now(),
        ]);
    }

    /**
     * Populate the rule set with the official M-CHAT-R/F interpretation rules.
     */
    public function withOfficialRules(): static
    {
        return $this->afterCreating(fn (RuleSet $ruleSet) => Mchat::seedOfficialRules($ruleSet));
    }
}
