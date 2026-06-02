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
        Schema::create('conversation_responses', function (Blueprint $table) {
            $table->id();
            $table->text("text_response");
            $table->text("response_result")->nullable();
            $table->foreignId("user_id")->constrained()->onDelete("cascade");
            $table->foreignId("conversation_id")->constrained()->onDelete("cascade");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_responses');
    }
};
