<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin account if not exists
        if (!User::where('email', 'admin@lakost.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@lakost.com',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]);
        }

        // Create a test user
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => 'penyewa',
            ]);
        }
    }
}
