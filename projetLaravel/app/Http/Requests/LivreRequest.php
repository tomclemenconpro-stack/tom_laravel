<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'exists:auteurs,id'],
            'editeur_id' => ['nullable', 'exists:editeurs,id'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'annee' => ['nullable', 'integer', 'min:1450', 'max:'.now()->year],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('livres', 'isbn')->ignore($this->route('livre')),
            ],
            'couverture' => ['nullable', 'url', 'max:2048'],
            'resume' => ['nullable', 'string'],
        ];
    }
}
