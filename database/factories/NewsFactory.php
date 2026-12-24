<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'title' => rtrim($title, '.'),
            'slug' => fake()->unique()->slug(5),
            'category' => fake()->randomElement(['Akademik', 'Prestasi', 'Riset', 'Kampus', 'Kemahasiswaan']),
            'author' => fake()->name(),
            'excerpt' => fake()->sentence(16),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
            'image_alt' => fake()->sentence(5),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
