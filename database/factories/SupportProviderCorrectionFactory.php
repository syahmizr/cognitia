<?php

namespace Database\Factories;

use App\Enums\CorrectionIssue;
use App\Enums\CorrectionStatus;
use App\Models\SupportProvider;
use App\Models\SupportProviderCorrection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportProviderCorrection>
 */
class SupportProviderCorrectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'support_provider_id' => SupportProvider::factory(),
            'reported_by_user_id' => User::factory(),
            'issue' => CorrectionIssue::Phone,
            'details' => 'The number listed rings a different clinic.',
            'status' => CorrectionStatus::Pending,
        ];
    }
}
