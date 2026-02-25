<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mood;
use App\Models\ShopItem;
use App\Models\Badge;
use App\Models\UserItem;
use App\Models\Task;
use App\Models\SubTask;
use Illuminate\Support\Facades\Hash;

class FokusinAjaCompleteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Moods
        $this->call(MoodSeeder::class);

        // 2. Seed Badges
        $this->call(BadgeSeeder::class);

        // 3. Seed Shop Items
        $this->call(ShopItemSeeder::class);

        // 4. Create / Update Demo User
        $user = User::updateOrCreate(
            ['email' => 'billy@gmail.com'],
            [
                'name' => 'Billy',
                'password' => Hash::make('password'),
                'level' => 5,
                'xp' => 450,
                'f_coins' => 1250,
                'streak_count' => 7,
                'last_activity_date' => now()->toDateString(),
                'current_mode' => 'focus',
                'inventory' => json_encode(['streak_freeze' => 2]),
            ]
        );

        // 5. Unlock Custom Mode for User
        $customModeItem = ShopItem::where('type', 'theme_unlock')->first();
        if ($customModeItem) {
            UserItem::updateOrCreate(
                ['user_id' => $user->id, 'shop_item_id' => $customModeItem->id],
                ['quantity' => 1, 'purchased_at' => now()]
            );
        }

        // 6. Seed some tasks
        if ($user->tasks()->count() === 0) {
            $task = Task::create([
                'user_id' => $user->id,
                'title' => 'Belajar Laravel Migration',
                'description' => 'Merapikan database dan memantapkan relasi antar tabel.',
                'status' => 'pending',
                'priority' => 'high',
                'deadline' => now()->addDays(2),
                'xp_reward' => 100,
            ]);

            SubTask::create(['task_id' => $task->id, 'title' => 'Baca dokumentasi Laravel', 'status' => 'completed']);
            SubTask::create(['task_id' => $task->id, 'title' => 'Buat migrasi baru', 'status' => 'pending']);
            SubTask::create(['task_id' => $task->id, 'title' => 'Jalankan php artisan migrate', 'status' => 'pending']);
        }
    }
}
