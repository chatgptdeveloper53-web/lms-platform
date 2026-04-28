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
        User::updateOrCreate(
            ['email' => 'admin@eduréussite.com'],
            [
                'nom' => 'Administrator',
                'password' => bcrypt('admin@2026'),
                'role' => Role::Administrateur,
                'active' => true,
                'date_inscription' => now(),
            ]
        );

        // Create test student user
        $student = User::updateOrCreate(
            ['email' => 'etudiant@example.com'],
            [
                'nom' => 'Mouheb Abderrahim',
                'password' => bcrypt('password'),
                'role' => Role::Etudiant,
                'active' => true,
                'date_inscription' => now(),
            ]
        );

        // Call course seeder
        $this->call(CourseSeeder::class);
    }
}
