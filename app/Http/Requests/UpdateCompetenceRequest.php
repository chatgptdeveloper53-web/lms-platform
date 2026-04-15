<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompetenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->value === 'administrateur';
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255|unique:competences,nom,' . $this->competence->id,
            'description' => 'nullable|string|max:1000',
        ];
    }
}
