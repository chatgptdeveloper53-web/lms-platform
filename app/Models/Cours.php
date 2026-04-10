<?php

namespace App\Models;

use App\Enums\NiveauDifficulte;
use App\Enums\StatutCours;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cours extends Model
{
    protected $table = 'cours';

    protected $fillable = [
        'titre', 'description', 'objectifs', 'niveau', 'duree_estimee',
        'date_creation', 'date_publication', 'statut', 'image_couverture',
        'nombre_vues', 'taux_completion', 'enseignant_id', 'categorie_id',
    ];

    protected $casts = [
        'niveau'           => NiveauDifficulte::class,
        'statut'           => StatutCours::class,
        'date_creation'    => 'date',
        'date_publication' => 'date',
        'taux_completion'  => 'float',
    ];

    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function etudiants(): BelongsToMany
    {
        return $this->belongsToMany(Etudiant::class, 'cours_etudiant')
            ->withPivot(['progression', 'date_inscription'])
            ->withTimestamps();
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class, 'cours_competence');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('ordre');
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function sondage(): HasOne
    {
        return $this->hasOne(Sondage::class);
    }

    public function recommandations(): HasMany
    {
        return $this->hasMany(Recommandation::class);
    }
}
