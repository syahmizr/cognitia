<?php

namespace Database\Factories;

use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChildMember>
 */
class ChildMemberFactory extends Factory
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
            'user_id' => User::factory(),
            'role' => ChildMemberRole::Educator,
            'relationship_label' => null,
            'status' => MembershipStatus::Active,
            'joined_at' => now(),
        ];
    }

    /**
     * Indicate that the membership has a specific role.
     */
    public function role(ChildMemberRole $role): static
    {
        return $this->state(fn (array $attributes) => ['role' => $role]);
    }

    /**
     * Indicate that the membership has been revoked.
     */
    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MembershipStatus::Revoked,
            'revoked_at' => now(),
        ]);
    }
}
