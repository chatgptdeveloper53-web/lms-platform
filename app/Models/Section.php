<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    protected $fillable = ['cours_id', 'titre', 'description', 'ordre'];

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }

    public function contenus(): HasMany
    {
        return $this->hasMany(Contenu::class)->orderBy('ordre');
    }
}
