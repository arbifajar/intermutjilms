<?php

// database/factories/ModuleFactory.php
namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        $modules = [
            'Greetings & Introduction',
            'Describing Daily Routine',
            'Ordering Food at a Restaurant',
            'Talking about Hobbies',
            'Asking for Directions'
        ];

        return [
            'title' => $this->faker->randomElement($modules),
            'description' => 'Learn how to master this essential English topic.',
            'subjects_id' => Subject::factory(), // Chaining ke Subject
            'order_id' => $this->faker->numberBetween(1, 10),
            'content' => $this->faker->randomElement([1, 2, 3]), // 1: Content, 2: Video, 3: Conv
        ];
    }
}