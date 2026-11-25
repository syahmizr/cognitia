<?php

namespace Database\Factories;

use App\Enums\SourcePermission;
use App\Models\SupportSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportSource>
 */
class SupportSourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'name' => fake()->company(),
            'url' => fake()->url(),
            'permission_status' => SourcePermission::PermissionGranted,
            'is_register' => false,
            'dataset_date' => null,
        ];
    }

    /**
     * The Ministry of Health open facility dataset.
     */
    public function moh(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => SupportSource::MOH,
            'name' => 'Ministry of Health Malaysia: public facilities',
            'permission_status' => SourcePermission::OpenData,
            'dataset_date' => '2025-12-31',
        ]);
    }

    /**
     * A directory Cognitia may only link to.
     */
    public function linkOnly(): static
    {
        return $this->state(fn (array $attributes) => ['permission_status' => SourcePermission::LinkOnly]);
    }
}
