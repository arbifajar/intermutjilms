<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('avatars', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Misal: "Pak Polisi", "Rina Barista"
            $table->enum('gender', ['male', 'female']); 
            $table->text('description')->nullable();
            // Menyimpan path gambar (GIF)
            $table->string('path_idle');    // Gambar diam
            $table->string('path_talking'); // Gambar bicara
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avatars');
    }
};
