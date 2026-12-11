<?php

namespace Database\Factories;

use App\Enums\ActivityArea;
use App\Enums\ContentStatus;
use App\Models\ParentActivity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParentActivity>
 */
class ParentActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'slug' => fake()->unique()->slug(3),
            'title' => ['en' => $title, 'ms' => $title],
            'summary' => ['en' => fake()->sentence(), 'ms' => fake()->sentence()],
            'area' => ActivityArea::Play,
            'setting' => 'home',
            'min_age_months' => 12,
            'max_age_months' => 36,
            'materials' => ['en' => ['A soft ball'], 'ms' => ['Bola lembut']],
            'duration_minutes' => 10,
            'instructions' => ['en' => ['Sit facing your child.'], 'ms' => ['Duduk menghadap anak anda.']],
            'guidance' => ['en' => fake()->sentence(), 'ms' => fake()->sentence()],
            'safety' => ['en' => fake()->sentence(), 'ms' => fake()->sentence()],
            'source_title' => 'CDC: What you can do for your child',
            'source_url' => 'https://www.cdc.gov/act-early/milestones/2-years.html',
            'status' => ContentStatus::Published,
        ];
    }
}
