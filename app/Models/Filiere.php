<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    use HasFactory;

    protected $table = 'filieres';

    // champs qu'on peut remplir avec create() / update()
    protected $fillable = ['code', 'nom', 'description'];

    // une filière a plusieurs étudiants
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class);
    }

    // une filière a plusieurs cours
    public function cours(): HasMany
    {
        return $this->hasMany(Cours::class);
    }
}
