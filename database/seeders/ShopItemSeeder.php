<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShopItem;

class ShopItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Custom Mode Unlock',
                'description' => 'Buka kebebasan penuh! Pilih warna tema dan durasi sesukamu.',
                'type' => 'theme_unlock',
                'price' => 500,
                'payload' => json_encode(['feature' => 'custom_mode']),
                'is_active' => true,
            ],
            [
                'name' => 'Streak Freeze',
                'description' => 'Libur sehari? Tak masalah! Streak kamu tetap aman.',
                'type' => 'consumable',
                'price' => 200,
                'payload' => json_encode(['item_code' => 'streak_freeze']),
                'is_active' => true,
            ],
            [
                'name' => 'Double XP (1 Jam)',
                'description' => 'Dapatkan XP 2x lipat lebih cepat selama satu jam!',
                'type' => 'consumable',
                'price' => 300,
                'payload' => json_encode(['item_code' => 'double_xp', 'duration' => 60]),
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            ShopItem::updateOrCreate(['type' => $item['type']], $item);
        }
    }
}
