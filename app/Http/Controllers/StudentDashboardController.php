<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Cours;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Only students can access
        if ($user->role !== Role::Etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        $etudiant = $user->etudiant
            ?? $user->etudiant()->create(['progression_globale' => 0]);

        // Mes cours (enrolled)
        $mesCours = $etudiant->cours()
            ->with('enseignant.user', 'sections.contenus', 'categorie')
            ->orderBy('cours_etudiant.date_inscription', 'desc')
            ->paginate(6);

        // Cours recommandés
        $coursRecommandes = Cours::where('statut', 'publie')
            ->whereNotIn('id', $etudiant->cours->pluck('id')->toArray())
            ->with('enseignant.user', 'categorie')
            ->limit(6)
            ->get();

        // Stats
        $stats = [
            'total_cours' => $etudiant->cours->count(),
            'cours_en_cours' => $etudiant->cours->where('pivot.progression', '<', 100)->count(),
            'cours_termines' => $etudiant->cours->where('pivot.progression', '>=', 100)->count(),
            'progression_moyenne' => round($etudiant->cours->avg('pivot.progression') ?? 0),
            'total_heures' => $etudiant->cours->count() * 10,
        ];

        return view('student.dashboard-edumall', compact('etudiant', 'mesCours', 'coursRecommandes', 'stats'));
    }
}
