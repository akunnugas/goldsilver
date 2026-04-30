<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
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
            'application_id' => Application::factory()->create()->id,
            'module_code' => fake()->unique()->word(),
            'base_path' => '/' . implode('/', fake()->words(fake()->numberBetween(0, 4))),
        ];
    }
}
