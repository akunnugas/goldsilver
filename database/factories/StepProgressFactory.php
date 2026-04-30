<?php

namespace Database\Factories;

use App\Models\ApplicationUsersRole;
use App\Models\NavigationStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StepProgress>
 */
class StepProgressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_users_role_id' => ApplicationUsersRole::factory()->create()->id,
            'navigation_step_id' => NavigationStep::factory()->create()->id,
            'is_done' => fake()->boolean(),
        ];
    }
}
