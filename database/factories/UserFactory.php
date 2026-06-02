<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'password' => Hash::make('123'), // Password standar untuk demo
        ];
    }

    // State khusus untuk Admin
    public function admin(): Factory
    {
        return $this->state(fn (array $attributes) => ['access_id' => 1]);
    }

    // State khusus untuk Guru
    public function guru(): Factory
    {
        return $this->state(fn (array $attributes) => ['access_id' => 2]);
    }

    // State khusus untuk Siswa
    public function siswa(): Factory
    {
        return $this->state(fn (array $attributes) => ['access_id' => 3]);
    }
}