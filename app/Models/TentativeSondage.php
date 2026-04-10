<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TentativeSondage extends Model
{
    protected $table = 'tentatives_sondage';

    protected $fillable = ['sondage_id', 'etudiant_id', 'date'];

    protected $casts = [
        'date' => 'date',
    ];

    public function sondage(): BelongsTo
    {
        return $this->belongsTo(Sondage::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function choix(): HasMany
    {
        return $this->hasMany(ChoixSondage::class);
    }
}
