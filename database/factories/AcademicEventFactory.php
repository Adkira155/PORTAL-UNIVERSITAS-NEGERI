<?php

namespace Database\Factories;

use App\Models\AcademicEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicEvent>
 */
class AcademicEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-1 year', '+1 year');

        return [
            'title' => fake()->unique()->sentence(5),
            'slug' => fake()->unique()->slug(5),
            'description' => fake()->paragraph(),
            'location' => fake()->randomElement(['Sistem Informasi Akademik', 'Ruang Ujian', 'Auditorium Kampus', 'Kampus']),
            'image' => null,
            'academic_year' => fake()->randomElement(['2025/2026', '2026/2027']),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'category' => fake()->randomElement(['krs', 'kuliah', 'uts', 'uas', 'libur', 'lainnya']),
            'start_date' => $start,
            'end_date' => fake()->boolean(50) ? (clone $start)->modify('+'.fake()->numberBetween(1, 7).' days') : null,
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
