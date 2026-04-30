<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\ApplicationUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApplicationUserLog>
 */
class ApplicationUserLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_user_id' => ApplicationUser::factory()->create()->id,
            'origin' => fake()->url(),
            'updated_path' => '/' . implode('/', fake()->words(fake()->numberBetween(0, 4))),
            'device' => fake()->word(),
            'browser' => fake()->word(),
            'browser_version' => fake()->numberBetween(0, 100),
            'platform' => fake()->macPlatformToken(),
            'platform_version' => fake()->numberBetween(0, 100),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'last_action' => fake()->randomElement(['check_step', 'uncheck_step', 'reset_navigation_step', 'check_many_step'])
        ];
    }
}
