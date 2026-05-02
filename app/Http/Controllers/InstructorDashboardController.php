<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Cours;
use Illuminate\Http\Request;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Check if user is an instructor
        if ($user->role !== Role::Enseignant || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        $enseignant = $user->enseignant;

        // Get instructor's courses
        $mesCours = Cours::where('enseignant_id', $enseignant->id)
            ->with('categorie', 'etudiants')
            ->orderBy('date_creation', 'desc')
            ->get();

        // Calculate stats
        $stats = [
            'total_cours' => $mesCours->count(),
            'total_etudiants' => $mesCours->sum(fn($cours) => $cours->etudiants->count()),
            'total_vues' => $mesCours->sum('nombre_vues'),
            'cours_publies' => $mesCours->where('statut.value', 'publie')->count(),
        ];

        return view('instructor.dashboard', compact('enseignant', 'mesCours', 'stats'));
    }
}
