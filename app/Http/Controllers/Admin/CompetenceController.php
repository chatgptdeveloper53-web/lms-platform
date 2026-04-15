<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompetenceRequest;
use App\Http\Requests\UpdateCompetenceRequest;
use App\Models\Competence;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences = Competence::orderBy('nom')->paginate(15);
        return view('admin.pages.competencies', compact('competences'));
    }

    public function create()
    {
        return view('admin.pages.competencies-form');
    }

    public function store(StoreCompetenceRequest $request)
    {
        Competence::create($request->validated());
        return redirect()->route('admin.competencies.index')->with('success', 'Compétence créée.');
    }

    public function edit(Competence $competence)
    {
        return view('admin.pages.competencies-form', compact('competence'));
    }

    public function update(UpdateCompetenceRequest $request, Competence $competence)
    {
        $competence->update($request->validated());
        return redirect()->route('admin.competencies.index')->with('success', 'Compétence mise à jour.');
    }

    public function destroy(Competence $competence)
    {
        $competence->delete();
        return redirect()->route('admin.competencies.index')->with('success', 'Compétence supprimée.');
    }
}
