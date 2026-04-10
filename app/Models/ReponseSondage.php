<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReponseSondage extends Model
{
    protected $table = 'reponses_sondage';

    protected $fillable = ['question_sondage_id', 'texte', 'valeur'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuestionSondage::class, 'question_sondage_id');
    }
}
