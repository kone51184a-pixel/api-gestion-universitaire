<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enseignant extends Model
{
    use HasFactory;

    protected $table = 'enseignants';

    protected $fillable = ['nom', 'prenom', 'email', 'specialite', 'telephone'];

    // un enseignant donne plusieurs cours
    public function cours(): HasMany
    {
        return $this->hasMany(Cours::class);
    }
}
