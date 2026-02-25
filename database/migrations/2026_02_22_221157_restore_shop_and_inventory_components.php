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
        // 1. Restore Shop Items Table
        Schema::create('shop_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('type'); // 'theme', 'consumable', 'upgrade'
            $table->integer('price');
            $table->json('payload')->nullable(); // configuration
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Restore User Items Table (owned items)
        Schema::create('user_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('shop_item_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamp('purchased_at')->useCurrent();
            $table->timestamps();
        });

        // 3. Restore User Columns
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'custom_theme_color')) {
                $table->string('custom_theme_color')->nullable()->after('f_coins');
            }
            if (!Schema::hasColumn('users', 'inventory')) {
                $table->json('inventory')->nullable()->after('custom_theme_color');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['custom_theme_color', 'inventory']);
        });
        Schema::dropIfExists('user_items');
        Schema::dropIfExists('shop_items');
    }
};
