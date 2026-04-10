<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TentativeQuiz extends Model
{
    protected $table = 'tentatives_quiz';

    protected $fillable = ['quiz_id', 'etudiant_id', 'score', 'reussie', 'date_tentative'];

    protected $casts = [
        'score'          => 'float',
        'reussie'        => 'boolean',
        'date_tentative' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }
}
