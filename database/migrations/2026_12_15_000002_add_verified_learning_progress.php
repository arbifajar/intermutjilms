<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_moduls', function (Blueprint $table) {
            $table->timestamp('content_completed_at')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
        });
        Schema::table('user_exams', fn (Blueprint $table) => $table->timestamp('completed_at')->nullable()->index());
        Schema::table('answers', function (Blueprint $table) {
            $table->timestamp('graded_at')->nullable();
            $table->unsignedBigInteger('graded_by')->nullable();
        });
        Schema::table('conversation_sessions', function (Blueprint $table) {
            $table->string('assessment_status')->default('pending');
            $table->json('assessment')->nullable();
            $table->unsignedBigInteger('graded_by')->nullable();
            $table->timestamp('graded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('conversation_sessions', fn (Blueprint $table) => $table->dropColumn(['assessment_status', 'assessment', 'graded_by', 'graded_at']));
        Schema::table('answers', fn (Blueprint $table) => $table->dropColumn(['graded_at', 'graded_by']));
        Schema::table('user_exams', function (Blueprint $table) {
            $table->dropIndex(['completed_at']);
            $table->dropColumn('completed_at');
        });
        Schema::table('user_moduls', function (Blueprint $table) {
            $table->dropIndex(['completed_at']);
            $table->dropColumn(['content_completed_at', 'completed_at']);
        });
    }
};
