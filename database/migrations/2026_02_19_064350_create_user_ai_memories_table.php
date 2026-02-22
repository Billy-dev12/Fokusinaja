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
        Schema::create('user_ai_memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // AI Context Data
            $table->string('personality_type')->nullable(); // e.g. "Procrastinator", "Perfectionist"
            $table->text('weakness')->nullable(); // e.g. "Mudah terdistraksi HP"
            $table->string('strongest_time')->nullable(); // e.g. "Pagi hari", "Malam"
            $table->text('distraction_pattern')->nullable(); // e.g. "Sering buka sosmed pas sore"
            $table->text('interests')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_ai_memories');
    }
};
