<?php

namespace Database\Factories;

use App\Models\ApplicationUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ApplicationUsersRoleFactory extends Factory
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
            'role_code' => fake()->unique()->word(),
        ];
    }
}
