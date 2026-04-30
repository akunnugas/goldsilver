<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\ApplicationClient;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApplicationUser>
 */
class ApplicationUserFactory extends Factory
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
            'reference_code' => (string) Str::uuid(),
            'client_id' => ApplicationClient::factory()->create()->id,
            'name' => fake()->userName(),
            'email' => fake()->email(),
        ];
    }
}
