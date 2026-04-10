<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChoixSondage extends Model
{
    protected $table = 'choix_sondage';

    protected $fillable = ['tentative_sondage_id', 'question_sondage_id', 'valeur_choisie'];

    public function tentative(): BelongsTo
    {
        return $this->belongsTo(TentativeSondage::class, 'tentative_sondage_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuestionSondage::class, 'question_sondage_id');
    }
}
