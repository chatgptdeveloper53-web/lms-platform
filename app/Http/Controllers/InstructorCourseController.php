<?php

namespace App\Http\Controllers;

use App\Enums\NiveauDifficulte;
use App\Models\Categorie;
use App\Models\Cours;
use Illuminate\Http\Request;

class InstructorCourseController extends Controller
{
    /**
     * Show the form to create a new course
     */
    public function create()
    {
        $user = auth()->user();

        // Check if user is an instructor
        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        $categories = Categorie::all();
        $levels = NiveauDifficulte::cases();

        return view('instructor.courses.create', compact('categories', 'levels'));
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Check if user is an instructor
        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'objectifs' => 'nullable|string',
            'niveau' => 'required|in:debutant,intermediaire,avance',
            'duree_estimee' => 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'statut' => 'required|in:brouillon,en_attente_validation,publie,archive',
        ]);

        $validated['enseignant_id'] = $user->enseignant->id;
        $validated['date_creation'] = now();

        if ($validated['statut'] === 'publie') {
            $validated['date_publication'] = now();
        }

        $cours = Cours::create($validated);

        return redirect()->route('instructor.dashboard')
            ->with('success', 'Cours créé avec succès!');
    }

    /**
     * Show the form to edit a course
     */
    public function edit(Cours $cours)
    {
        $user = auth()->user();

        // Check if user is an instructor and owns this course
        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres cours.');
        }

        $categories = Categorie::all();
        $levels = NiveauDifficulte::cases();

        return view('instructor.courses.edit', compact('cours', 'categories', 'levels'));
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, Cours $cours)
    {
        $user = auth()->user();

        // Check if user is an instructor and owns this course
        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres cours.');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'objectifs' => 'nullable|string',
            'niveau' => 'required|in:debutant,intermediaire,avance',
            'duree_estimee' => 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'statut' => 'required|in:brouillon,en_attente_validation,publie,archive',
        ]);

        // Set publication date if publishing for first time
        if ($validated['statut'] === 'publie' && $cours->statut->value !== 'publie') {
            $validated['date_publication'] = now();
        }

        $cours->update($validated);

        return redirect()->route('instructor.dashboard')
            ->with('success', 'Cours modifié avec succès!');
    }

    /**
     * Delete the specified course
     */
    public function destroy(Cours $cours)
    {
        $user = auth()->user();

        // Check if user is an instructor and owns this course
        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez supprimer que vos propres cours.');
        }

        $titre = $cours->titre;
        $cours->delete();

        return redirect()->route('instructor.dashboard')
            ->with('success', "Le cours \"$titre\" a été supprimé.");
    }
}
