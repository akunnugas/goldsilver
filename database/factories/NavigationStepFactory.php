<?php

namespace Database\Factories;

use App\Models\Navigation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NavigationStep>
 */
class NavigationStepFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'order' => fake()->randomNumber(),
            'file_url' => fake()->url(),
            'path' => '/' . implode('/', fake()->words(fake()->numberBetween(0, 4))),
            'navigation_id' => Navigation::factory()->create()->id,
        ];
    }
}
