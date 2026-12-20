<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cours extends Model
{
    use HasFactory;

    // "cours" est déjà au pluriel : on donne le nom de la table nous-mêmes
    protected $table = 'cours';

    protected $fillable = [
        'code', 'intitule', 'description', 'volume_horaire', 'filiere_id', 'enseignant_id',
    ];

    protected $casts = [
        'volume_horaire' => 'integer',
    ];

    // un cours appartient à une filière
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    // un cours est donné par un enseignant
    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(Enseignant::class);
    }
}
