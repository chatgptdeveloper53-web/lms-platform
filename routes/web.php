<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InstructeurController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\CompetenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    // Redirect student to survey if not completed
    if ($user->role->value === 'etudiant' && $user->etudiant && !$user->etudiant->survey_completed) {
        return redirect()->route('survey.initial');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/survey/initial', [SurveyController::class, 'initialSurvey'])->name('survey.initial');
    Route::post('/survey/initial', [SurveyController::class, 'submitInitialSurvey'])->name('survey.submit');
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        // Dashboard

        
        Route::get('/dashboard', function () {
            return view('admin.pages.dashboard');
        })->name('dashboard');

        // User Management
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/ban', [UserController::class, 'ban'])->name('users.ban');
        Route::post('/users/{user}/unban', [UserController::class, 'unban'])->name('users.unban');
        Route::get('/instructors', [InstructeurController::class, 'index'])->name('instructors.index');
        Route::get('/students',    [EtudiantController::class,    'index'])->name('students.index');

        // Course Management
        Route::get('/courses', function () {
            return view('admin.pages.courses');
        })->name('courses.index');

        // Categories & Competencies CRUD
        Route::resource('categories', CategorieController::class);
        Route::resource('competencies', CompetenceController::class);

        // Content Management
        Route::get('/content', function () {
            return view('admin.pages.content');
        })->name('content.index');

        // Assessment & Feedback
        Route::get('/quizzes', function () {
            return view('admin.pages.quizzes');
        })->name('quizzes.index');

        Route::get('/surveys', function () {
            return view('admin.pages.surveys');
        })->name('surveys.index');

        // Analytics
        Route::get('/reports', function () {
            return view('admin.pages.reports');
        })->name('reports.index');

        // Settings
        Route::get('/settings', function () {
            return view('admin.pages.settings');
        })->name('settings');
    });
});

require __DIR__.'/auth.php';
