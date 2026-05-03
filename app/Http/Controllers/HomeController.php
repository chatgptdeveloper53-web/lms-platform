<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Cours;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get all categories
        $categories = Categorie::all();

        // Get featured/top courses (limit to 8)
        $courses = Cours::where('statut', 'publie')
            ->with('enseignant.user', 'categorie')
            ->orderBy('nombre_vues', 'desc')
            ->limit(8)
            ->get();

        return view('welcome', compact('categories', 'courses'));
    }
}
