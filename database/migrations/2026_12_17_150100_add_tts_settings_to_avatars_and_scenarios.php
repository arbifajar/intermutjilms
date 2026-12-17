<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('avatars', function (Blueprint $table) {
            $table->string('tts_voice', 64)->nullable();
            $table->decimal('tts_speed', 4, 2)->default(1.00);
        });
        Schema::table('conversation_scenarios', function (Blueprint $table) {
            $table->decimal('tts_speed_override', 4, 2)->nullable();
        });
    }
    public function down(): void {
        Schema::table('conversation_scenarios', fn (Blueprint $table) => $table->dropColumn('tts_speed_override'));
        Schema::table('avatars', fn (Blueprint $table) => $table->dropColumn(['tts_voice', 'tts_speed']));
    }
};
