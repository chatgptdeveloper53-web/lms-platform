<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContenuVideo extends Model
{
    protected $table = 'contenus_video';

    protected $fillable = ['contenu_id', 'url', 'duree', 'resolution', 'sous_titres'];

    protected $casts = [
        'sous_titres' => 'boolean',
    ];

    public function contenu(): BelongsTo
    {
        return $this->belongsTo(Contenu::class);
    }
}
