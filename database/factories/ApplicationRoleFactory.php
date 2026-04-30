<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApplicationRole>
 */
class ApplicationRoleFactory extends Factory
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
            'role_code' => fake()->randomElement([
                User::ROLE_ADMIN, User::ROLE_SUPERADMIN
            ]),
            'application_id' => Application::factory()->create()->id,
        ];
    }
}
