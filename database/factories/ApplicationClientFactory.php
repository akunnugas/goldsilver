<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApplicationClient>
 */
class ApplicationClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory()->create()->id,
            'code' => Str::random(10),
            'name' => fake()->unique()->word(),
            'url' => fake()->unique()->url(),
            'is_active' => true,
            'sync_from' => fake()->word(),
        ];
    }
}
