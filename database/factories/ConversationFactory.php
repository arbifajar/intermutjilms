<?php

// database/factories/ConversationFactory.php
namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    public function definition(): array
    {
        $scenarios = [
            [
                'title' => 'At the Coffee Shop',
                'description' => 'Practice ordering a drink.',
                'chat' => 'Teacher: Welcome! What can I get for you? Student: I would like a large latte, please. Teacher: Anything else? Student: No, that is all.'
            ],
            [
                'title' => 'Checking into a Hotel',
                'description' => 'Practice hotel check-in phrases.',
                'chat' => 'Teacher: Good afternoon. Do you have a reservation? Student: Yes, the name is John Doe. Teacher: Perfect, here is your key card.'
            ]
        ];

        $scenario = $this->faker->randomElement($scenarios);

        return [
            'title' => $scenario['title'],
            'description' => $scenario['description'],
            'modules_id' => Module::factory(), // Chaining ke Module
            'conversation' => $scenario['chat'],
            'chat' => $scenario['chat'],
        ];
    }
}