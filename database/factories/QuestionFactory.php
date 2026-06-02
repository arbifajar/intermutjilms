<?php

// database/factories/QuestionFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    // database/factories/QuestionFactory.php
public function definition(): array
    {
        $soal = [
            ['q' => 'She ___ to the market every morning.', 'a' => 'goes', 'b' => 'go', 'c' => 'going', 'd' => 'gone', 'e' => 'went', 'key' => 'a'],
            ['q' => 'They ___ playing football yesterday.', 'a' => 'was', 'b' => 'were', 'c' => 'are', 'd' => 'is', 'e' => 'be', 'key' => 'b'],
            ['q' => 'I have ___ that movie three times.', 'a' => 'see', 'b' => 'sees', 'c' => 'saw', 'd' => 'seen', 'e' => 'seeing', 'key' => 'd'],
        ];

        $data = $this->faker->randomElement($soal);

        return [
            'number' => $this->faker->numberBetween(1, 100), // <--- TAMBAHKAN INI
            'type' => 1,
            'question' => $data['q'],
            'option_a' => $data['a'], 'point_a' => ($data['key'] == 'a' ? 20 : 0),
            'option_b' => $data['b'], 'point_b' => ($data['key'] == 'b' ? 20 : 0),
            'option_c' => $data['c'], 'point_c' => ($data['key'] == 'c' ? 20 : 0),
            'option_d' => $data['d'], 'point_d' => ($data['key'] == 'd' ? 20 : 0),
            'option_e' => $data['e'], 'point_e' => ($data['key'] == 'e' ? 20 : 0),
        ];
    }
}