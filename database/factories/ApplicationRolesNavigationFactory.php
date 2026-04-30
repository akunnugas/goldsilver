<?php

namespace Database\Factories;

use App\Models\ApplicationRole;
use App\Models\Navigation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApplicationRolesNavigation>
 */
class ApplicationRolesNavigationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_role_id' => ApplicationRole::factory(),
            'navigation_id' => Navigation::factory(),
        ];
    }
}
