<?php

namespace Database\Factories;

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ObservationReport>
 */
class ObservationReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_profile_id' => ChildProfile::factory(),
            'observer_role' => ChildMemberRole::Educator,
            'observer_name' => fake()->name(),
            'relationship_label' => null,
            'observed_on' => now()->subDays(fake()->numberBetween(0, 30))->toDateString(),
            'environment' => fake()->randomElement(ObservationEnvironment::cases()),
            'environment_detail' => null,
            'content' => fake()->paragraph(),
            'submitted_at' => now(),
        ];
    }
}
