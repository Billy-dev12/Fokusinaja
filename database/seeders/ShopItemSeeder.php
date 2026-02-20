<?php

namespace Database\Seeders;

use App\Models\ShopItem;
use Illuminate\Database\Seeder;

class ShopItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Feature Unlock: Custom Mode
        ShopItem::updateOrCreate(
            ['name' => 'Unlock Custom Mode'],
            [
                'description' => 'Bebas pilih warna tema sesukamu! (Color Picker)',
                'type' => 'theme_unlock',
                'price' => 500, // Goal for user
                'payload' => ['unlock_custom' => true],
                'is_active' => true,
            ]
        );
    }
}
