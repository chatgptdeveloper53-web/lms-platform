<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->value === 'administrateur';
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255|unique:categories,nom',
            'description' => 'nullable|string|max:1000',
            'categorie_parente_id' => 'nullable|exists:categories,id',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'nom.unique' => 'Cette catégorie existe déjà.',
            'categorie_parente_id.exists' => 'La catégorie parente sélectionnée n\'existe pas.',
        ];
    }
}
