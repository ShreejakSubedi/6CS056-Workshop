<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'duration' => fake()->randomElement(['4 weeks', '8 weeks', '12 weeks']),
            'fee' => fake()->randomFloat(2, 100, 5000),
            'difficulty' => fake()->randomElement(['Easy', 'Medium', 'Hard']),
            'is_active' => fake()->boolean(),
        ];
    }
}
