<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompetenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->value === 'administrateur';
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255|unique:competences,nom',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'nom.unique' => 'Cette compétence existe déjà.',
        ];
    }
}
