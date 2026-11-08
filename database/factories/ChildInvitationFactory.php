<?php

namespace Database\Factories;

use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Models\ChildInvitation;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ChildInvitation>
 */
class ChildInvitationFactory extends Factory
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
            'invited_by_user_id' => User::factory(),
            'email' => fake()->unique()->safeEmail(),
            'role' => ChildMemberRole::Educator,
            'relationship_label' => 'Taska teacher',
            'token_hash' => ChildInvitation::hashToken(Str::random(64)),
            'status' => InvitationStatus::Pending,
            'expires_at' => now()->addDays(ChildInvitation::VALID_FOR_DAYS),
        ];
    }

    /**
     * Use a known plain token so tests can build the acceptance URL.
     */
    public function withToken(string $token): static
    {
        return $this->state(fn (array $attributes) => ['token_hash' => ChildInvitation::hashToken($token)]);
    }

    /**
     * Indicate that the invitation has lapsed.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => ['expires_at' => now()->subDay()]);
    }

    /**
     * Indicate that the parent revoked the invitation.
     */
    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvitationStatus::Revoked,
            'revoked_at' => now(),
        ]);
    }
}
