<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class EnseignantRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $enseignant = $this->route('enseignant');

        return [
            'nom'        => [$this->requis(), 'string', 'max:255'],
            'prenom'     => [$this->requis(), 'string', 'max:255'],
            'email'      => [$this->requis(), 'email', 'max:255', Rule::unique('enseignants', 'email')->ignore($enseignant)],
            'specialite' => ['nullable', 'string', 'max:255'],
            'telephone'  => ['nullable', 'string', 'max:30'],
        ];
    }

    public function attributes(): array
    {
        return ['prenom' => 'prénom', 'specialite' => 'spécialité', 'telephone' => 'téléphone'];
    }
}
