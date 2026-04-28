<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Cours;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

class CourseController extends Controller
{
    public function browse(Request $request)
    {
        $user = auth()->user();

        // Only students can browse courses
        if ($user->role !== Role::Etudiant || !$user->etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        $etudiant = $user->etudiant;
        $surveyResponse = $etudiant->reponseSondage;

        // Get student's already enrolled courses
        $enrolledCourseIds = $etudiant->cours->pluck('id')->toArray();

        // Start query for available courses
        $query = Cours::where('statut', 'publie')
            ->whereNotIn('id', $enrolledCourseIds)
            ->with('enseignant.user', 'categorie', 'sections');

        // Filter by category if provided
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // Filter by search term
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function (Builder $q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply intelligent filtering based on survey responses
        $coursesWithScores = [];

        if ($surveyResponse) {
            $allCourses = $query->get();

            foreach ($allCourses as $cours) {
                $score = $this->calculateRelevanceScore($cours, $surveyResponse);
                $coursesWithScores[] = [
                    'course' => $cours,
                    'score' => $score
                ];
            }

            // Sort by relevance score (highest first)
            usort($coursesWithScores, function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });

            // Extract just the courses and manually paginate
            $sortedCourses = collect($coursesWithScores)->map(fn($item) => $item['course']);
            $perPage = 9;
            $page = Paginator::resolveCurrentPage();
            $items = $sortedCourses->slice(($page - 1) * $perPage, $perPage)->values();

            $courses = new LengthAwarePaginator(
                $items,
                $sortedCourses->count(),
                $perPage,
                $page,
                [
                    'path' => Paginator::resolveCurrentPath(),
                    'query' => request()->query(),
                ]
            );
        } else {
            // If no survey, show all courses ordered by creation
            $courses = $query->orderBy('date_creation', 'desc')->paginate(9);
        }

        // Get categories for filter dropdown
        $categories = Categorie::all();

        return view('courses.browse-edumall', compact('courses', 'categories', 'surveyResponse'));
    }

    /**
     * Calculate relevance score based on survey response
     */
    private function calculateRelevanceScore(Cours $cours, $surveyResponse): float
    {
        $score = 0;

        // Experience level matching (30 points)
        if ($surveyResponse->experience === 'beginner' && $cours->niveau->value === 'debutant') {
            $score += 30;
        } elseif ($surveyResponse->experience === 'intermediate' && $cours->niveau->value === 'intermediaire') {
            $score += 30;
        } elseif ($surveyResponse->experience === 'advanced' && $cours->niveau->value === 'avance') {
            $score += 30;
        }

        // Learning style matching (25 points)
        if ($surveyResponse->learning_style === 'visual') {
            // Check if course has video content
            $hasVideo = $cours->sections()
                ->whereHas('contenus', function (Builder $q) {
                    $q->where('type', 'vidéo');
                })
                ->exists();
            if ($hasVideo) {
                $score += 25;
            }
        } elseif ($surveyResponse->learning_style === 'auditory') {
            // Courses with discussion/interaction elements
            $score += 15; // Base score for auditory learners
        } elseif ($surveyResponse->learning_style === 'reading') {
            // Check if course has text content
            $hasText = $cours->sections()
                ->whereHas('contenus', function (Builder $q) {
                    $q->where('type', 'texte');
                })
                ->exists();
            if ($hasText) {
                $score += 25;
            }
        } elseif ($surveyResponse->learning_style === 'kinesthetic') {
            // Courses with quizzes/interactive content
            if ($cours->quiz) {
                $score += 25;
            }
        }

        // Goal matching (20 points)
        if ($surveyResponse->goal === 'career') {
            // Professional/certification courses
            if (stripos($cours->titre, 'professional') !== false ||
                stripos($cours->titre, 'certification') !== false ||
                stripos($cours->titre, 'expert') !== false) {
                $score += 20;
            }
        } elseif ($surveyResponse->goal === 'hobby') {
            // Creative/interest courses
            if (stripos($cours->titre, 'creative') !== false ||
                stripos($cours->titre, 'art') !== false ||
                stripos($cours->titre, 'design') !== false) {
                $score += 20;
            }
        } elseif ($surveyResponse->goal === 'degree') {
            // Academic/certification courses
            $score += 15; // Base score
        } elseif ($surveyResponse->goal === 'improvement') {
            // Self-improvement courses
            $score += 10; // Base score for all
        }

        // Popularity boost (5 points)
        if ($cours->nombre_vues && $cours->nombre_vues > 100) {
            $score += 5;
        }

        return $score;
    }

    public function enroll(Request $request, $courseId)
    {
        $user = auth()->user();

        // Only students can enroll
        if ($user->role !== Role::Etudiant || !$user->etudiant) {
            abort(403, 'Accès réservé aux étudiants.');
        }

        $etudiant = $user->etudiant;
        $cours = Cours::findOrFail($courseId);

        // Check if already enrolled
        if ($etudiant->cours()->where('cours_id', $courseId)->exists()) {
            return redirect()->back()->with('warning', 'Vous êtes déjà inscrit à ce cours.');
        }

        // Check if course is published
        if ($cours->statut->value !== 'publie') {
            abort(403, 'Ce cours n\'est pas disponible.');
        }

        // Enroll the student
        $etudiant->cours()->attach($courseId, [
            'progression' => 0,
            'date_inscription' => now(),
        ]);

        return redirect()->route('student.dashboard')
                       ->with('success', "Vous êtes maintenant inscrit au cours: {$cours->titre}");
    }

    /**
     * Show single course detail
     */
    public function show($courseId)
    {
        $user = auth()->user();
        $cours = Cours::with('enseignant.user', 'sections.contenus', 'categorie')->findOrFail($courseId);

        // Check if user is enrolled
        $isEnrolled = false;
        if ($user && $user->role === Role::Etudiant && $user->etudiant) {
            $isEnrolled = $user->etudiant->cours()->where('cours_id', $courseId)->exists();
        }

        // Get survey response for context
        $surveyResponse = null;
        if ($user && $user->role === Role::Etudiant && $user->etudiant) {
            $surveyResponse = $user->etudiant->reponseSondage;
        }

        return view('courses.show', compact('cours', 'isEnrolled', 'surveyResponse'));
    }
}
