<?php

// database/factories/SubjectFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        // Materi Bahasa Inggris yang relevan untuk LMS
        $subjects = [
            ['name' => 'English for Beginners', 'description' => 'Fundamental English for daily life.'],
            ['name' => 'Business English', 'description' => 'Professional vocabulary for work.'],
            ['name' => 'English for Travel', 'description' => 'Helpful phrases for traveling abroad.'],
        ];

        return $this->faker->randomElement($subjects);
    }
}