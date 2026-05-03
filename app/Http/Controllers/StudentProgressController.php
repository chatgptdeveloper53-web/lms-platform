<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentProgressController extends Controller
{
    /**
     * Display student's enrolled courses with progress
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if user is a student
        if ($user->role->value !== 'etudiant' || !$user->etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        // Get all enrolled courses with progress
        $courses = $user->etudiant->cours()
            ->with('categorie', 'enseignant.user')
            ->get()
            ->map(fn($cours) => [
                'course' => $cours,
                'progress' => $cours->pivot->progression ?? 0,
                'date_inscription' => $cours->pivot->date_inscription
                    ? Carbon::parse($cours->pivot->date_inscription)
                    : null,
            ]);

        // Calculate overall progress
        $overallProgress = $courses->avg('progress') ?? 0;
        $totalEnrolled = $courses->count();
        $completedCourses = $courses->filter(fn($c) => $c['progress'] >= 100)->count();

        return view('student.progress.index', compact('courses', 'overallProgress', 'totalEnrolled', 'completedCourses'));
    }

    /**
     * Display single course progress details
     */
    public function show(Cours $cours)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if user is a student
        if ($user->role->value !== 'etudiant' || !$user->etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        // Check if student is enrolled in this course
        $enrollment = $user->etudiant->cours()->where('cours_id', $cours->id)->first();
        if (!$enrollment) {
            abort(404, 'Vous n\'êtes pas inscrit à ce cours.');
        }

        $progress = $enrollment->pivot->progression ?? 0;
        $dateInscription = $enrollment->pivot->date_inscription
            ? Carbon::parse($enrollment->pivot->date_inscription)
            : null;

        // Get course sections and contents
        $sections = $cours->sections()->with('contenus')->get();

        // Calculate content completion rate
        $totalContents = $sections->flatMap(fn($s) => $s->contenus)->count();
        $viewedContents = 0; // This would need to be tracked per content

        return view('student.progress.show', compact('cours', 'progress', 'dateInscription', 'sections', 'totalContents', 'viewedContents'));
    }

    /**
     * Update course progress
     */
    public function update(Request $request, Cours $cours)
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if user is a student
        if ($user->role->value !== 'etudiant' || !$user->etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        // Check if student is enrolled in this course
        $enrollment = $user->etudiant->cours()->where('cours_id', $cours->id)->first();
        if (!$enrollment) {
            abort(404, 'Vous n\'êtes pas inscrit à ce cours.');
        }

        $validated = $request->validate([
            'progress' => 'required|integer|min:0|max:100',
        ]);

        // Update progress
        $user->etudiant->cours()->updateExistingPivot($cours->id, [
            'progression' => $validated['progress'],
        ]);

        // Update course completion rate if this is an instructor viewing
        if ($request->user()->role->value === 'enseignant') {
            $avgProgress = $cours->etudiants()->avg('progression') ?? 0;
            $cours->update(['taux_completion' => $avgProgress / 100]);
        }

        return response()->json([
            'message' => 'Progression mise à jour',
            'progress' => $validated['progress'],
        ]);
    }
}
