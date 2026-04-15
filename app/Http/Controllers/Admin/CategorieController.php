<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::with('parent', 'sousCategories')
            ->whereNull('categorie_parente_id')
            ->orderBy('nom')
            ->paginate(15);
        return view('admin.pages.categories', compact('categories'));
    }

    public function create()
    {
        $parents = Categorie::whereNull('categorie_parente_id')->orderBy('nom')->get();
        return view('admin.pages.categories-form', compact('parents'));
    }

    public function store(StoreCategorieRequest $request)
    {
        Categorie::create($request->validated());
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(Categorie $categorie)
    {
        $parents = Categorie::where('id', '!=', $categorie->id)
            ->whereNull('categorie_parente_id')->orderBy('nom')->get();
        return view('admin.pages.categories-form', compact('categorie', 'parents'));
    }

    public function update(UpdateCategorieRequest $request, Categorie $categorie)
    {
        $categorie->update($request->validated());
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->cours()->count() > 0 || $categorie->sousCategories()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une catégorie avec des cours ou sous-catégories.');
        }
        $categorie->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
