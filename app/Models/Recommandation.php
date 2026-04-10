<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommandation extends Model
{
    protected $fillable = [
        'profil_apprentissage_id', 'cours_id', 'score', 'raison', 'date_generation',
    ];

    protected $casts = [
        'score'           => 'float',
        'date_generation' => 'date',
    ];

    public function profil(): BelongsTo
    {
        return $this->belongsTo(ProfilApprentissage::class, 'profil_apprentissage_id');
    }

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }
}
