<?php

namespace Database\Factories;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportProvider>
 */
class SupportProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'support_source_id' => SupportSource::factory(),
            'external_ref' => fake()->unique()->numerify('##-########'),
            'name' => 'Klinik Kesihatan '.fake()->city(),
            'provider_type' => ProviderType::GovernmentFacility,
            'facility_type_raw' => 'KLINIK KESIHATAN',
            'address' => fake()->streetAddress(),
            'postcode' => '43650',
            'district' => 'HULU LANGAT',
            'state' => 'SELANGOR',
            'phone' => null,
            'latitude' => 2.95,
            'longitude' => 101.78,
            'verification_status' => ProviderVerification::OfficialDataset,
            'is_active' => true,
        ];
    }

    /**
     * Place the listing at the given coordinates.
     */
    public function at(float $latitude, float $longitude): static
    {
        return $this->state(fn (array $attributes) => ['latitude' => $latitude, 'longitude' => $longitude]);
    }

    /**
     * A practitioner checked on an official register.
     */
    public function verifiedPractitioner(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Dr '.fake()->name(),
            'provider_type' => ProviderType::Practitioner,
            'facility_type_raw' => null,
            'verification_status' => ProviderVerification::VerifiedOnRegister,
            'register_name' => 'National Specialist Register',
            'register_number' => fake()->numerify('#####'),
            'verified_at' => now()->toDateString(),
        ]);
    }

    /**
     * A community listing nobody has checked yet.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'provider_type' => ProviderType::InterventionCentre,
            'verification_status' => ProviderVerification::CommunityUnverified,
        ]);
    }
}
