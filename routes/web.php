<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InstructeurController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\CompetenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentProgressController;
use App\Http\Controllers\InstructorDashboardController;
use App\Http\Controllers\InstructorCourseController;
use App\Http\Controllers\CourseContentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstructorContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/dashboard', function () {
    $user = auth()->user();

    // Students
    if ($user->role->value === 'etudiant') {
        if ($user->etudiant && !$user->etudiant->survey_completed) {
            return redirect()->route('survey.initial');
        }
        return redirect()->route('student.dashboard');
    }

    // Admins
    if ($user->role->value === 'administrateur') {
        return redirect()->route('admin.dashboard');
    }

    // Instructors
    if ($user->role->value === 'enseignant') {
        return redirect()->route('instructor.dashboard');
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
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/student/progress', [StudentProgressController::class, 'index'])->name('student.progress.index');
    Route::get('/student/progress/{cours}', [StudentProgressController::class, 'show'])->name('student.progress.show');
    Route::put('/student/progress/{cours}', [StudentProgressController::class, 'update'])->name('student.progress.update');
    Route::get('/instructor/dashboard', [InstructorDashboardController::class, 'index'])->name('instructor.dashboard');

    // Instructor Course Management
    Route::prefix('instructor/courses')->name('instructor.courses.')->group(function () {
        Route::get('/', [InstructorCourseController::class, 'index'])->name('index');
        Route::get('/create', [InstructorCourseController::class, 'create'])->name('create');
        Route::post('/', [InstructorCourseController::class, 'store'])->name('store');
        Route::get('/{cours}/edit', [InstructorCourseController::class, 'edit'])->name('edit');
        Route::put('/{cours}', [InstructorCourseController::class, 'update'])->name('update');
        Route::delete('/{cours}', [InstructorCourseController::class, 'destroy'])->name('destroy');

        // Course Content Management
        Route::get('/{cours}/content', [InstructorContentController::class, 'index'])->name('content.index');
        Route::post('/{cours}/sections', [InstructorContentController::class, 'storeSection'])->name('sections.store');
        Route::put('/{cours}/sections/{section}', [InstructorContentController::class, 'updateSection'])->name('sections.update');
        Route::delete('/{cours}/sections/{section}', [InstructorContentController::class, 'destroySection'])->name('sections.destroy');
        Route::post('/{cours}/sections/{section}/contenus', [InstructorContentController::class, 'storeContenu'])->name('contenus.store');
        Route::delete('/{cours}/contenus/{contenu}', [InstructorContentController::class, 'destroyContenu'])->name('contenus.destroy');
    });

    // Courses
    Route::get('/courses/browse', [CourseController::class, 'browse'])->name('courses.browse');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');

    // Course Content
    Route::get('/courses/{cours}/content', [CourseContentController::class, 'index'])->name('courses.content.index');
    Route::get('/courses/{cours}/content/{contenu}', [CourseContentController::class, 'show'])->name('courses.content.show');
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
