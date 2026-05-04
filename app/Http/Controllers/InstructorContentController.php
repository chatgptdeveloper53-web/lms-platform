<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use App\Models\Cours;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorContentController extends Controller
{
    private function authorizeOwner(Cours $cours): void
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$cours->enseignant || $cours->enseignant->user_id !== $user->id) {
            abort(403);
        }
    }

    public function index(Cours $cours)
    {
        $this->authorizeOwner($cours);
        $sections = $cours->sections()->with('contenus')->get();
        return view('instructor.courses.content', compact('cours', 'sections'));
    }

    public function storeSection(Request $request, Cours $cours)
    {
        $this->authorizeOwner($cours);
        $validated = $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);
        $ordre = ($cours->sections()->max('ordre') ?? 0) + 1;
        $cours->sections()->create(array_merge($validated, ['ordre' => $ordre]));
        return back()->with('success', 'Section ajoutée avec succès.');
    }

    public function updateSection(Request $request, Cours $cours, Section $section)
    {
        $this->authorizeOwner($cours);
        $validated = $request->validate(['titre' => 'required|string|max:255']);
        $section->update($validated);
        return back()->with('success', 'Section mise à jour.');
    }

    public function destroySection(Cours $cours, Section $section)
    {
        $this->authorizeOwner($cours);
        $section->delete();
        return back()->with('success', 'Section supprimée.');
    }

    public function storeContenu(Request $request, Cours $cours, Section $section)
    {
        $this->authorizeOwner($cours);
        $validated = $request->validate([
            'titre'         => 'required|string|max:255',
            'type'          => 'required|in:video,pdf,texte',
            'description'   => 'nullable|string',
            'duree'         => 'nullable|integer|min:1',
            // video
            'url'           => 'required_if:type,video|nullable|url|max:500',
            // pdf
            'url_fichier'   => 'required_if:type,pdf|nullable|string|max:500',
            'nombre_pages'  => 'nullable|integer|min:1',
            // texte
            'contenu_html'  => 'required_if:type,texte|nullable|string',
        ]);

        $ordre = ($section->contenus()->max('ordre') ?? 0) + 1;
        $contenu = $section->contenus()->create([
            'titre'       => $validated['titre'],
            'type'        => $validated['type'],
            'description' => $validated['description'] ?? null,
            'duree'       => $validated['duree'] ?? null,
            'ordre'       => $ordre,
        ]);

        match ($validated['type']) {
            'video' => $contenu->video()->create([
                'url'   => $validated['url'],
                'duree' => $validated['duree'] ?? null,
            ]),
            'pdf' => $contenu->pdf()->create([
                'url_fichier'  => $validated['url_fichier'],
                'nombre_pages' => $validated['nombre_pages'] ?? null,
            ]),
            'texte' => $contenu->texte()->create([
                'contenu_html' => $validated['contenu_html'],
                'est_riche'    => true,
            ]),
        };

        return back()->with('success', 'Contenu ajouté avec succès.');
    }

    public function destroyContenu(Cours $cours, Contenu $contenu)
    {
        $this->authorizeOwner($cours);
        $contenu->delete();
        return back()->with('success', 'Contenu supprimé.');
    }
}
