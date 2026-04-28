<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Etudiant extends Model
{
    protected $fillable = ['user_id', 'progression_globale', 'survey_completed'];

    protected $casts = [
        'progression_globale' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cours(): BelongsToMany
    {
        return $this->belongsToMany(Cours::class, 'cours_etudiant')
            ->withPivot(['progression', 'date_inscription'])
            ->withTimestamps();
    }

    public function profilApprentissage(): HasOne
    {
        return $this->hasOne(ProfilApprentissage::class);
    }

    public function tentativesQuiz(): HasMany
    {
        return $this->hasMany(TentativeQuiz::class);
    }

    public function tentativesSondage(): HasMany
    {
        return $this->hasMany(TentativeSondage::class);
    }

    public function reponseSondage(): HasOne
    {
        return $this->hasOne(ReponseSondageEtudiant::class);
    }
}
