<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder cho user mặc định
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Gọi cả CategorySeeder và ProductSeeder
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
