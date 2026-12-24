<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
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
            'category' => fake()->randomElement(['Akademik', 'Keuangan', 'Kemahasiswaan', 'Umum']),
            'excerpt' => fake()->sentence(16),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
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
