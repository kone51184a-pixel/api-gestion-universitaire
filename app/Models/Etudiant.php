<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etudiant extends Model
{
    use HasFactory;

    protected $table = 'etudiants';

    protected $fillable = [
        'matricule', 'nom', 'prenom', 'email', 'telephone', 'date_naissance', 'filiere_id',
    ];

    // la date sort au format "2004-05-17" dans le JSON
    protected $casts = [
        'date_naissance' => 'date:Y-m-d',
    ];

    // un étudiant appartient à une filière
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }
}
