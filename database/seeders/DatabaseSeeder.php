<?php

namespace Database\Seeders;

use App\Enums\Role;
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
        // Create default admin account
        User::create([
            'nom' => 'Administrator',
            'email' => 'admin@eduréussite.com',
            'password' => bcrypt('admin@2026'),
            'role' => Role::Administrateur->value,
            'date_inscription' => now(),
        ]);

        // Create test user
        User::factory()->create([
            'nom' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
