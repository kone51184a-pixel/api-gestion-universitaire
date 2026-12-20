<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CoursRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $cours = $this->route('cours');

        return [
            'code'           => [$this->requis(), 'string', 'max:20', Rule::unique('cours', 'code')->ignore($cours)],
            'intitule'       => [$this->requis(), 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'volume_horaire' => [$this->requis(), 'integer', 'min:1'],
            'filiere_id'     => [$this->requis(), 'integer', 'exists:filieres,id'],     // la filière doit exister
            'enseignant_id'  => [$this->requis(), 'integer', 'exists:enseignants,id'],  // l'enseignant doit exister
        ];
    }

    public function attributes(): array
    {
        return [
            'intitule' => 'intitulé', 'volume_horaire' => 'volume horaire',
            'filiere_id' => 'filière', 'enseignant_id' => 'enseignant',
        ];
    }
}
