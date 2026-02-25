<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Billy',
            'email' => 'billy@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            MoodSeeder::class,
            ShopItemSeeder::class,
            BadgeSeeder::class,
            FokusinAjaCompleteSeeder::class,
        ]);
    }
}
