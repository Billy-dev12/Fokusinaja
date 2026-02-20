<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mood;
use Illuminate\Support\Facades\DB;

class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing moods to avoid duplicates or stale data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Mood::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $moods = [
            [
                'name' => 'Happy',
                'icon' => '😄',
                'color_hex' => '#fbbf24', // Amber/Yellow
                'suggestion_text' => 'Great vibes! Lets tackle some creative tasks.',
                'background_path' => null,
            ],
            [
                'name' => 'Productive',
                'icon' => '🚀',
                'color_hex' => '#8b5cf6', // Violet/Purple
                'suggestion_text' => 'You are on fire! Focus on high-priority work.',
                'background_path' => null,
            ],
            [
                'name' => 'Stressed',
                'icon' => '😫',
                'color_hex' => '#3b82f6', // Blue (Calming)
                'suggestion_text' => 'Take it easy. Start with small, manageable tasks.',
                'background_path' => null,
            ],
            [
                'name' => 'Tired',
                'icon' => '😴',
                'color_hex' => '#10b981', // Emerald/Green (Refreshing)
                'suggestion_text' => 'Maybe a quick nap first? Or handle light admin work.',
                'background_path' => null,
            ],
            [
                'name' => 'Anxious',
                'icon' => '😰',
                'color_hex' => '#f43f5e', // Rose/Red (Warmth)
                'suggestion_text' => 'Breathe. Pick one thing and focus only on that.',
                'background_path' => null,
            ],
        ];

        foreach ($moods as $mood) {
            Mood::create($mood);
        }
    }
}
