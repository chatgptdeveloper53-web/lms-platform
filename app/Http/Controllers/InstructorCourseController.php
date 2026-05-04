<?php

namespace App\Http\Controllers;

use App\Enums\NiveauDifficulte;
use App\Models\Categorie;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorCourseController extends Controller
{
    private function instructor(): User
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role->value !== 'enseignant' || !$user->enseignant) {
            abort(403, 'Accès réservé aux instructeurs.');
        }

        return $user;
    }

    public function index(Request $request)
    {
        $user = $this->instructor();

        $query = Cours::where('enseignant_id', $user->enseignant->id)
            ->withCount('etudiants');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $mesCours = $query->orderByDesc('created_at')->get();

        $eid = $user->enseignant->id;
        $counts = [
            'tous'                  => Cours::where('enseignant_id', $eid)->count(),
            'publie'                => Cours::where('enseignant_id', $eid)->where('statut', 'publie')->count(),
            'brouillon'             => Cours::where('enseignant_id', $eid)->where('statut', 'brouillon')->count(),
            'en_attente_validation' => Cours::where('enseignant_id', $eid)->where('statut', 'en_attente_validation')->count(),
            'archive'               => Cours::where('enseignant_id', $eid)->where('statut', 'archive')->count(),
        ];

        return view('instructor.courses.index', compact('mesCours', 'counts'));
    }

    public function create()
    {
        $this->instructor();

        $categories = Categorie::all();
        $levels = NiveauDifficulte::cases();

        return view('instructor.courses.create', compact('categories', 'levels'));
    }

    public function store(Request $request)
    {
        $user = $this->instructor();

        $validated = $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string',
            'objectifs'    => 'nullable|string',
            'niveau'       => 'required|in:debutant,intermediaire,avance',
            'duree_estimee'=> 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'statut'       => 'required|in:brouillon,en_attente_validation,publie,archive',
        ]);

        $validated['enseignant_id'] = $user->enseignant->id;
        $validated['date_creation'] = now();

        if ($validated['statut'] === 'publie') {
            $validated['date_publication'] = now();
        }

        Cours::create($validated);

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Cours créé avec succès !');
    }

    public function edit(Cours $cours)
    {
        $user = $this->instructor();

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres cours.');
        }

        $categories = Categorie::all();
        $levels = NiveauDifficulte::cases();

        return view('instructor.courses.edit', compact('cours', 'categories', 'levels'));
    }

    public function update(Request $request, Cours $cours)
    {
        $user = $this->instructor();

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez modifier que vos propres cours.');
        }

        $validated = $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string',
            'objectifs'    => 'nullable|string',
            'niveau'       => 'required|in:debutant,intermediaire,avance',
            'duree_estimee'=> 'required|integer|min:1',
            'categorie_id' => 'required|exists:categories,id',
            'statut'       => 'required|in:brouillon,en_attente_validation,publie,archive',
        ]);

        if ($validated['statut'] === 'publie' && $cours->statut->value !== 'publie') {
            $validated['date_publication'] = now();
        }

        $cours->update($validated);

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Cours modifié avec succès !');
    }

    public function destroy(Cours $cours)
    {
        $user = $this->instructor();

        if ($cours->enseignant_id !== $user->enseignant->id) {
            abort(403, 'Vous ne pouvez supprimer que vos propres cours.');
        }

        $titre = $cours->titre;
        $cours->delete();

        return redirect()->route('instructor.courses.index')
            ->with('success', "Le cours \"$titre\" a été supprimé.");
    }
}
