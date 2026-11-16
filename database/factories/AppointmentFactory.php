<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\ChildProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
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
            'type' => AppointmentType::FollowupInterview,
            'provider' => 'Dr. '.fake()->lastName(),
            'location' => 'Klinik Kesihatan '.fake()->city(),
            'scheduled_at' => now()->addDays(10)->setTime(9, 30),
            'status' => AppointmentStatus::Scheduled,
        ];
    }

    /**
     * Schedule the appointment the given number of days from now (negative for the past).
     */
    public function inDays(int $days): static
    {
        return $this->state(fn (array $attributes) => ['scheduled_at' => now()->addDays($days)]);
    }
}
