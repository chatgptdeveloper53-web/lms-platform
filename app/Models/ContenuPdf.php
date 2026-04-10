<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContenuPdf extends Model
{
    protected $table = 'contenus_pdf';

    protected $fillable = ['contenu_id', 'url_fichier', 'nombre_pages', 'taille_fichier'];

    public function contenu(): BelongsTo
    {
        return $this->belongsTo(Contenu::class);
    }
}
