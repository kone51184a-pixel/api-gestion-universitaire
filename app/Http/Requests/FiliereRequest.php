<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class FiliereRequest extends ApiFormRequest
{
    public function rules(): array
    {
        $filiere = $this->route('filiere'); // présent en modification, null en création

        return [
            'code'        => [$this->requis(), 'string', 'max:20', Rule::unique('filieres', 'code')->ignore($filiere)],
            'nom'         => [$this->requis(), 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return ['code' => 'code', 'nom' => 'nom', 'description' => 'description'];
    }
}
