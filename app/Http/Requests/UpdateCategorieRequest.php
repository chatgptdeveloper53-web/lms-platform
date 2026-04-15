<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->value === 'administrateur';
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255|unique:categories,nom,' . $this->categorie->id,
            'description' => 'nullable|string|max:1000',
            'categorie_parente_id' => 'nullable|exists:categories,id',
        ];
    }
}
