<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use App\Models\Cours;
use App\Models\Section;
use Illuminate\Http\Request;

class CourseContentController extends Controller
{
    /**
     * Display course lessons view with sidebar
     */
    public function index(Cours $cours)
    {
        $user = auth()->user();

        // Check if user is enrolled in this course or is the instructor
        $isEnrolled = false;
        if ($user->role->value === 'etudiant' && $user->etudiant) {
            $isEnrolled = $user->etudiant->cours()->where('cours_id', $cours->id)->exists();
        } elseif ($user->role->value === 'enseignant' && $user->enseignant) {
            $isEnrolled = $cours->enseignant_id === $user->enseignant->id;
        }

        if (!$isEnrolled) {
            abort(403, 'Vous ne pouvez pas accéder à ce cours.');
        }

        // Get all sections with their contents
        $sections = $cours->sections()->with('contenus')->get();

        // Get the first content to display by default
        $contenu = null;
        if ($sections->isNotEmpty() && $sections->first()->contenus->isNotEmpty()) {
            $contenu = $sections->first()->contenus->first();
        }

        return view('courses.content.index', compact('cours', 'sections', 'contenu'));
    }

    /**
     * Display specific lesson content
     */
    public function show(Cours $cours, Contenu $contenu)
    {
        $user = auth()->user();

        // Check if user is enrolled in this course or is the instructor
        $isEnrolled = false;
        if ($user->role->value === 'etudiant' && $user->etudiant) {
            $isEnrolled = $user->etudiant->cours()->where('cours_id', $cours->id)->exists();
        } elseif ($user->role->value === 'enseignant' && $user->enseignant) {
            $isEnrolled = $cours->enseignant_id === $user->enseignant->id;
        }

        if (!$isEnrolled) {
            abort(403, 'Vous ne pouvez pas accéder à ce cours.');
        }

        // Check if content belongs to this course
        if ($contenu->section->cours_id !== $cours->id) {
            abort(404, 'Le contenu demandé n\'existe pas.');
        }


        // Increment view count
        $contenu->increment('nombre_vues');

        // Get all sections with their contents for sidebar
        $sections = $cours->sections()->with('contenus')->get();

        // Get previous and next content
        $allContentus = $cours->sections()
            ->with('contenus')
            ->get()
            ->flatMap(fn($section) => $section->contenus);

        $currentIndex = $allContentus->search(fn($c) => $c->id === $contenu->id);
        $previousContenu = $currentIndex > 0 ? $allContentus[$currentIndex - 1] : null;
        $nextContenu = $currentIndex < $allContentus->count() - 1 ? $allContentus[$currentIndex + 1] : null;

        return view('courses.content.show', compact('cours', 'contenu', 'sections', 'previousContenu', 'nextContenu'));
    }
}
