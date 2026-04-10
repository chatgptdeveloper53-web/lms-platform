<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $table = 'quizzes';

    protected $fillable = [
        'cours_id', 'titre', 'description',
        'duree_limite', 'tentative_max', 'seuil_reussite', 'taux_reussite',
    ];

    protected $casts = [
        'seuil_reussite' => 'float',
        'taux_reussite'  => 'float',
    ];

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }

    public function tentatives(): HasMany
    {
        return $this->hasMany(TentativeQuiz::class);
    }
}
