<?php

namespace Database\Factories;

use App\Enums\CottageStatus;
use App\Models\Cottage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cottage>
 */
class CottageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true).' Cottage';

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'category' => fake()->randomElement(['beachfront', 'family', 'cabana', 'pavilion']),
            'description' => fake()->sentence(16),
            'capacity' => fake()->numberBetween(4, 16),
            'day_rate' => fake()->randomElement([1800, 2500, 4200, 5500]),
            'overnight_rate' => fake()->randomElement([3400, 4800, 7900, 9500]),
            'amenities' => ['Ocean View', 'Grill Area', 'Power Outlet'],
            'status' => CottageStatus::Available,
        ];
    }
}
