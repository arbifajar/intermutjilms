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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->integer("number");
            $table->integer("type");
            $table->integer("pretest_id")->nullable();
            $table->integer("posttest_id")->nullable();
            $table->integer("exam_id")->nullable();
            $table->longText('question');
            $table->longText("attachments")->nullable();
            $table->longText("audios")->nullable();
            $table->longText("videos")->nullable();
            $table->longText("option_a")->nullable();
            $table->longText("option_b")->nullable();
            $table->longText("option_c")->nullable();
            $table->longText("option_d")->nullable();
            $table->longText("option_e")->nullable();
            $table->integer("point_a")->nullable();
            $table->integer("point_b")->nullable();
            $table->integer("point_c")->nullable();
            $table->integer("point_d")->nullable();
            $table->integer("point_e")->nullable();
            $table->integer("point_essay")->nullable();
            $table->longText("keywords")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
