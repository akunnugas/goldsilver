<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->state(),
            'application_id' => (string) Str::uuid(),
            'application_secret' => (string) Str::password(10, true, true, false, false),
            'cms_sync_service' => fake()->randomElement(['siakad']),
        ];
    }
}
