<?php

namespace Database\Factories; // Harus persis ini

use App\Models\School; // Sesuaikan dengan lokasi model Anda
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolFactory extends Factory
{
    protected $model = School::class; // Tambahkan baris ini jika perlu

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}