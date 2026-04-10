<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContenuTexte extends Model
{
    protected $table = 'contenus_texte';

    protected $fillable = ['contenu_id', 'contenu_html', 'est_riche'];

    protected $casts = [
        'est_riche' => 'boolean',
    ];

    public function contenu(): BelongsTo
    {
        return $this->belongsTo(Contenu::class);
    }
}
