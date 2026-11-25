<?php

namespace Database\Factories;

use App\Enums\SupportSpecialty;
use App\Models\SupportProvider;
use App\Models\SupportProviderService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportProviderService>
 */
class SupportProviderServiceFactory extends Factory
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
            'stage' => SupportSpecialty::GeneralChildHealth->defaultStage(),
            'specialty' => SupportSpecialty::GeneralChildHealth,
            'evidence' => 'MoH facility type',
        ];
    }

    /**
     * Offer a given specialty in its usual stage.
     */
    public function specialty(SupportSpecialty $specialty): static
    {
        return $this->state(fn (array $attributes) => ['specialty' => $specialty, 'stage' => $specialty->defaultStage()]);
    }
}
