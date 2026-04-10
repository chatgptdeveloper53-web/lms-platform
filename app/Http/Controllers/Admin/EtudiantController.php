<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = User::where('role', Role::Etudiant)
            ->with(['etudiant.cours'])
            ->orderBy('created_at', 'desc')
            ->get();

       

        return view('admin.pages.students', compact('etudiants'));
    }
}
