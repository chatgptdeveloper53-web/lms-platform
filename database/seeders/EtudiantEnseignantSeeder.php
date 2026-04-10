<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EtudiantEnseignantSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Etudiant records for all student users
        $etudiants = User::where('role', Role::Etudiant)->get();
        foreach ($etudiants as $user) {
            if (!$user->etudiant) {
                Etudiant::create([
                    'user_id' => $user->id,
                    'progression_globale' => rand(0, 100),
                ]);
            }
        }

        // Create Enseignant records for all instructor users
        $instructeurs = User::where('role', Role::Enseignant)->get();
        foreach ($instructeurs as $user) {
            if (!$user->enseignant) {
                Enseignant::create([
                    'user_id' => $user->id,
                    'specialite' => 'Développement Web',
                    'bio' => 'Instructeur expérimenté dans le domaine.',
                ]);
            }
        }
    }
}