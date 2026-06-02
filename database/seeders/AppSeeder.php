<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Jalankan sesuai urutan hierarki
        \App\Models\Access::insert([
            ["name" => "Admin"], ["name" => "Guru"], ["name" => "Siswa"]
        ]);

        // Cukup panggil 1x, factory akan otomatis membuat relasinya
        \App\Models\Module::factory()->count(5)->create(); 
        
        // Buat beberapa siswa untuk demo
        \App\Models\User::factory()->count(10)->siswa()->create();
    }
}
