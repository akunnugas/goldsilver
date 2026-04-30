<?php

namespace Database\Factories;

use App\Models\ApplicationRole;
use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Navigation>
 */
class NavigationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'navigation_code' => (string) Str::uuid(),
            'title' => fake()->sentence(3),
            'subtitle' => fake()->sentence(10),
            'order' => fake()->randomNumber(2),
            'file_url' => fake()->url(),
            'module_id' => Module::factory()->create()->id,
            'is_published' => true,
        ];
    }
}
