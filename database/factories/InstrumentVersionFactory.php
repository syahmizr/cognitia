<?php

namespace Database\Factories;

use App\Enums\AnswerValue;
use App\Enums\VersionStatus;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use App\Support\Mchat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstrumentVersion>
 */
class InstrumentVersionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => InstrumentVersion::MCHAT_R,
            'name' => 'Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R)',
            'language' => 'ms',
            'version_label' => fake()->unique()->bothify('test-v##??'),
            'copyright_notice' => '© 2009 Diana Robins, Deborah Fein, & Marianne Barton',
            'min_age_months' => 16,
            'max_age_months' => 30,
            'status' => VersionStatus::Draft,
        ];
    }

    /**
     * Indicate that the version is the active one.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VersionStatus::Active,
            'activated_at' => now(),
        ]);
    }

    /**
     * Create the twenty M-CHAT-R items with the official risk-answer mapping.
     */
    public function withItems(): static
    {
        return $this->afterCreating(function (InstrumentVersion $version): void {
            foreach (range(1, Mchat::ITEM_COUNT) as $number) {
                ChecklistItem::factory()->for($version)->create([
                    'item_number' => $number,
                    'risk_answer' => in_array($number, Mchat::YES_IS_RISK_ITEMS, true) ? AnswerValue::Yes : AnswerValue::No,
                ]);
            }
        });
    }
}
