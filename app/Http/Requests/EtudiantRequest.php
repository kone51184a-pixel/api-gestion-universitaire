<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class EtudiantRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $etudiant = $this->route('etudiant');

        return [
            'matricule'      => [$this->requis(), 'string', 'max:30', Rule::unique('etudiants', 'matricule')->ignore($etudiant)],
            'nom'            => [$this->requis(), 'string', 'max:255'],
            'prenom'         => [$this->requis(), 'string', 'max:255'],
            'email'          => [$this->requis(), 'email', 'max:255', Rule::unique('etudiants', 'email')->ignore($etudiant)],
            'telephone'      => ['nullable', 'string', 'max:30'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'filiere_id'     => [$this->requis(), 'integer', 'exists:filieres,id'], // la filière doit exister
        ];
    }

    public function attributes(): array
    {
        return [
            'prenom' => 'prénom', 'telephone' => 'téléphone',
            'date_naissance' => 'date de naissance', 'filiere_id' => 'filière',
        ];
    }
}
