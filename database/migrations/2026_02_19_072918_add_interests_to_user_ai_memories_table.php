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
        Schema::table('user_ai_memories', function (Blueprint $table) {
            $table->text('interests')->nullable()->after('distraction_pattern');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_ai_memories', function (Blueprint $table) {
            $table->dropColumn('interests');
        });
    }
};
