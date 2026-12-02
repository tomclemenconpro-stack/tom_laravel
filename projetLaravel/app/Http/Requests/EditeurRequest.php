<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditeurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('editeurs', 'nom')->ignore($this->route('editeur')),
            ],
            'ville' => ['nullable', 'string', 'max:255'],
            'site_web' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }
}
