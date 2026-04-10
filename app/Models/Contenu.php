<?php

namespace App\Models;

use App\Enums\TypeContenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contenu extends Model
{
    protected $fillable = [
        'section_id', 'type', 'titre', 'description',
        'ordre', 'duree', 'nombre_vues', 'contenu_requis_id',
    ];

    protected $casts = [
        'type' => TypeContenu::class,
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function contenuRequis(): BelongsTo
    {
        return $this->belongsTo(Contenu::class, 'contenu_requis_id');
    }

    public function video(): HasOne
    {
        return $this->hasOne(ContenuVideo::class);
    }

    public function pdf(): HasOne
    {
        return $this->hasOne(ContenuPdf::class);
    }

    public function texte(): HasOne
    {
        return $this->hasOne(ContenuTexte::class);
    }

    public function detail(): HasOne
    {
        return match ($this->type) {
            TypeContenu::Video  => $this->video(),
            TypeContenu::PDF    => $this->pdf(),
            TypeContenu::Texte  => $this->texte(),
        };
    }
}
