<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            [
                'name' => 'Pemula Produktif',
                'description' => 'Selesaikan tugas pertamamu.',
                'icon' => '🌱',
                'xp_bonus' => 50,
                'condition_type' => 'xp', // Simple trigger
                'condition_value' => 50, // Minimal XP (assuming 1 task gives 50)
            ],
            [
                'name' => 'Konsisten 3 Hari',
                'description' => 'Login dan beraktivitas selama 3 hari berturut-turut.',
                'icon' => '🔥',
                'xp_bonus' => 100,
                'condition_type' => 'streak',
                'condition_value' => 3,
            ],
            [
                'name' => 'Master Fokus',
                'description' => 'Mencapai total 1000 XP.',
                'icon' => '🧘',
                'xp_bonus' => 200,
                'condition_type' => 'xp',
                'condition_value' => 1000,
            ],
            [
                'name' => 'Minggu Emas',
                'description' => 'Streak selama 7 hari penuh!',
                'icon' => '🏆',
                'xp_bonus' => 500,
                'condition_type' => 'streak',
                'condition_value' => 7,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::firstOrCreate(['name' => $badge['name']], $badge);
        }
    }
}
