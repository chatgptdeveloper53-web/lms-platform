<?php

namespace App\Models;

use App\Enums\NiveauDifficulte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class ProfilApprentissage extends Model
{
    protected $table = 'profils_apprentissage';

    protected $fillable = ['etudiant_id', 'niveau_global'];

    protected $casts = [
        'niveau_global' => NiveauDifficulte::class,
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class, 'profil_competence');
    }

    public function historiqueQuiz(): HasManyThrough
    {
        return $this->hasManyThrough(
            TentativeQuiz::class,
            Etudiant::class,
            'id',        // FK on etudiants
            'etudiant_id', // FK on tentatives_quiz
            'etudiant_id', // local key on profils_apprentissage
            'id'         // local key on etudiants
        );
    }

    public function recommandations(): HasMany
    {
        return $this->hasMany(Recommandation::class);
    }
}
