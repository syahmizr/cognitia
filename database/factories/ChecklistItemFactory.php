<?php

namespace Database\Factories;

use App\Enums\AnswerValue;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChecklistItem>
 */
class ChecklistItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'instrument_version_id' => InstrumentVersion::factory(),
            'item_number' => fake()->unique()->numberBetween(1, 200),
            'question_text' => fake()->sentence().'?',
            'example_text' => null,
            'risk_answer' => AnswerValue::No,
        ];
    }
}
