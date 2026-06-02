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
        Schema::create('conversation_scenarios', function (Blueprint $table) {
            $table->id();
            $table->integer('module_id');
            $table->integer('avatar_id');
            $table->string('title');
            $table->text('situation_description');
            $table->integer('max_turn')->default(10);
            
            // --- PERUBAHAN DI SINI ---
            // Kita pecah komponen AI agar bisa dirakit dinamis di Controller Siswa
            $table->string('bot_role'); // ex: "Barista"
            $table->string('user_role')->default('Student'); // ex: "Customer"
            $table->text('learning_goal'); // PENTING: Kunci Auto-Finish. ex: "Order coffee and pay"
            
            // Field lama 'ai_system_prompt' kita HAPUS atau GANTI fungsinya
            // Kita ganti jadi 'custom_instruction' untuk aturan tambahan dari guru
            $table->text('custom_instruction')->nullable(); 
            
            $table->string('initial_message');
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced']);
            
            // Meta data tidak wajib lagi karena role & goal sudah punya kolom sendiri
            // $table->json('meta_data')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_scenarios');
    }
};
