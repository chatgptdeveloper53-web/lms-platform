<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;

class InstructeurController extends Controller
{
    public function index()
    {
        $instructeurs = User::where('role', Role::Enseignant)
            ->with(['enseignant.cours.etudiants'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pages.instructors', compact('instructeurs'));
    }
}
