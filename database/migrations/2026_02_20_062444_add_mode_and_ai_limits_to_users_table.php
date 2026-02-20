<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('current_mode')->nullable();
            $table->integer('daily_ai_chats')->default(0);
            $table->date('last_ai_chat_date')->nullable();
            $table->integer('is_ai_unlimited')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_mode', 'daily_ai_chats', 'last_ai_chat_date', 'is_ai_unlimited']);
        });
    }
};
