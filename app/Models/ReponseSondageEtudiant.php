<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReponseSondageEtudiant extends Model
{
    protected $table = 'reponses_sondage_etudiants';

    protected $fillable = [
        'etudiant_id',
        'learning_style',
        'goal',
        'experience',
        'feedback',
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }
}
