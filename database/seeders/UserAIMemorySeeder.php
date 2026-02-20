<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserAIMemory;

class UserAIMemorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            UserAIMemory::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'personality_type' => 'Ambitious but Procrastinator',
                    'weakness' => 'Sering terdistraksi notifikasi HP saat sore',
                    'strongest_time' => 'Pagi hari (08:00 - 11:00)',
                    'distraction_pattern' => 'Buka sosmed kalau tugas susah',
                ]
            );
            $this->command->info("Memory created for user: {$user->name}");
        } else {
            $this->command->error("No user found! Please register a user first.");
        }
    }
}
