<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\Role;

class SurveyController extends Controller
{
    public function initialSurvey()
    {
        $user = auth()->user();

        // Only for students
        if ($user->role !== Role::Etudiant) {
            return redirect('/dashboard');
        }

        // Check if survey already completed
        if ($user->etudiant && $user->etudiant->survey_completed) {
            return redirect('/dashboard');
        }

        return view('survey.initial-survey');
    }

    public function submitInitialSurvey(Request $request)
    {
        $user = auth()->user();

        // Validate
        $validated = $request->validate([
            'learning_style' => 'required|in:visual,auditory,reading,kinesthetic',
            'goal' => 'required|in:career,hobby,degree,improvement',
            'experience' => 'required|in:beginner,intermediate,advanced',
            'feedback' => 'nullable|string|max:500',
        ]);

        // Mark survey as completed
        $user->etudiant->update(['survey_completed' => true]);

        // Store survey responses (you can expand this to save to a table)
        session(['survey_completed' => true, 'learning_style' => $validated['learning_style']]);

        return redirect('/dashboard')->with('success', 'Merci pour vos réponses!');
    }
}
