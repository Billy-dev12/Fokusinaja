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
        // 1. Add Indexes for Efficiency
        Schema::table('tasks', function (Blueprint $table) {
            $table->index('status');
            $table->index('deadline');
            $table->index('priority');
        });

        Schema::table('focus_sessions', function (Blueprint $table) {
            $table->index('start_time');
        });

        // 2. Cleanup Redundant Tables
        Schema::dropIfExists('user_items');
        Schema::dropIfExists('shop_items');

        // 3. Cleanup Redundant Columns in Users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['custom_theme_color', 'inventory']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('custom_theme_color')->nullable();
            $table->json('inventory')->nullable();
        });

        Schema::create('shop_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('type');
            $table->integer('price');
            $table->json('payload')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('user_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('shop_item_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamp('purchased_at')->useCurrent();
            $table->timestamps();
        });

        Schema::table('focus_sessions', function (Blueprint $table) {
            $table->dropIndex(['start_time']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['deadline']);
            $table->dropIndex(['priority']);
        });
    }
};
