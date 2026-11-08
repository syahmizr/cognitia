<?php

namespace Database\Factories;

use App\Enums\ChildMemberRole;
use App\Enums\ChildSex;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChildProfile>
 */
class ChildProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'display_name' => fake()->firstName(),
            'date_of_birth' => now()->subMonths(fake()->numberBetween(17, 29))->subDays(fake()->numberBetween(0, 20))->toDateString(),
            'sex' => fake()->randomElement(ChildSex::cases()),
            'care_setting' => fake()->randomElement([null, 'Taska', 'Home care']),
            'developmental_notes' => null,
        ];
    }

    /**
     * Set the child's age in completed months.
     */
    public function agedMonths(int $months): static
    {
        return $this->state(fn (array $attributes) => [
            'date_of_birth' => now()->subMonths($months)->subDays(3)->toDateString(),
        ]);
    }

    /**
     * Link the child to the given user as its primary parent.
     */
    public function withParent(?User $parent = null): static
    {
        return $this->afterCreating(function (ChildProfile $child) use ($parent): void {
            ChildMember::factory()->for($child, 'child')->create([
                'user_id' => ($parent ?? User::factory()->create())->id,
                'role' => ChildMemberRole::Parent,
            ]);
        });
    }
}
