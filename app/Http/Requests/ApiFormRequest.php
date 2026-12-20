<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base commune des validations de l'API :
 * - messages d'erreur en français ;
 * - en cas d'erreur, réponse JSON 422 au même format que le reste de l'API.
 */
abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pas d'authentification dans ce mini-projet
    }

    /** POST et PUT : champs obligatoires. PATCH : on n'envoie que ce qu'on modifie. */
    protected function requis(): string
    {
        return $this->isMethod('patch') ? 'sometimes' : 'required';
    }

    public function messages(): array
    {
        return [
            'required'    => 'Le champ :attribute est obligatoire.',
            'string'      => 'Le champ :attribute doit être un texte.',
            'max'         => 'Le champ :attribute ne doit pas dépasser :max caractères.',
            'email'       => 'Le champ :attribute doit être une adresse e-mail valide.',
            'unique'      => 'La valeur du champ :attribute est déjà utilisée.',
            'exists'      => 'La valeur du champ :attribute n\'existe pas.',
            'date'        => 'Le champ :attribute doit être une date valide (AAAA-MM-JJ).',
            'before'      => 'Le champ :attribute doit être une date passée.',
            'integer'     => 'Le champ :attribute doit être un nombre entier.',
            'min'         => 'Le champ :attribute doit être au moins :min.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Les données envoyées ne sont pas valides.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
