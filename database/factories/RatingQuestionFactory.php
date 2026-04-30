<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RatingQuestion>
 */
class RatingQuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => fake()->unique()->sentence(5),
            'question_description' => fake()->optional()->sentence(10),
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => fake()->randomElement([5, 7, 10]),
            'label_min' => fake()->word(),
            'label_max' => fake()->word(),
            'question_type' => 'optional',
            'question_category' => null,
            'position_order' => fake()->randomNumber(2),
            'created_by' => fake()->email(),
            'updated_by' => fake()->email(),
        ];
    }

    /**
     * Mandatory question state.
     */
    public function mandatory(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_mandatory' => true,
            'question_type' => 'mandatory',
        ]);
    }

    /**
     * Archived question state.
     */
    public function archived(): static
    {
        return $this->state(fn(array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
